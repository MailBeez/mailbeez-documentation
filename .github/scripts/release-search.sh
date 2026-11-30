#!/usr/bin/env bash
set -euo pipefail
state="$RUNNER_TEMP/guide-search"
run="$GITHUB_RUN_ID-$GITHUB_RUN_ATTEMPT"
host=91.99.89.223

transfer() {
    ssh -T -o BatchMode=yes -o IdentitiesOnly=yes -o StrictHostKeyChecking=yes \
        -o UserKnownHostsFile="$state/known_hosts" -o ConnectTimeout=5 -o ServerAliveInterval=15 \
        -i "$state/key" "forge@$host" "$1"
}

case "${1:?Expected release step}" in
prepare)
    mkdir -m 700 -p "$state" "$state/candidate" "$state/ollama"
    cd "$state"
    ssh-keygen -q -t ed25519 -N '' -f key
    echo "$host ssh-ed25519 AAAAC3NzaC1lZDI1NTE5AAAAINwNkfLH4Q45d/5XKka9d1+TTFKpdM4mY7Wj9V4jGz9Z" > known_hosts
    php -r 'exit(extension_loaded("pdo_sqlite") && extension_loaded("mbstring") ? 0 : 1);'
    composer --version
    google-chrome --version
    npm install --prefix "$state/browser" --no-audit --no-fund --ignore-scripts --save-exact playwright-core@1.56.1
    curl -fsSL --retry 3 -o ollama.tar.zst https://github.com/ollama/ollama/releases/download/v0.40.13/ollama-linux-amd64.tar.zst
    echo 'c9490e0f520be21271d969e6703f012268b1d39f8b70dd58854e5bfef7a75bb6  ollama.tar.zst' | sha256sum -c -
    tar --zstd -xf ollama.tar.zst -C ollama
    rm ollama.tar.zst
    export OLLAMA_HOST=127.0.0.1:11434
    ollama/bin/ollama serve > ollama.log 2>&1 </dev/null &
    curl --retry 12 --retry-connrefused --retry-delay 1 -fsS "http://$OLLAMA_HOST/api/version"
    ollama/bin/ollama pull embeddinggemma
    ;;
request)
    params=(--url-query "search_builder=$INDEX_BUILDER")
    if [[ $INDEX_BUILDER == github-actions ]]; then
        pub=$(awk '{print $2}' "$state/key.pub")
        params+=(--url-query "search_key=$pub")
    fi
    # Only the public key travels with the hook. Forge binds it to this candidate.
    curl --silent --show-error --fail --output /dev/null --proto '=https' --max-time 30 \
        --request POST "${params[@]}" --url-query "search_v5=$GITHUB_SHA" \
        --url-query "search_run=$run" "${FORGE_DEPLOY_URL:?Missing deployment hook}"
    ;;
build)
    cd "$state/candidate"
    ready=false
    for ((i=0; i<75; i++)); do
        if transfer export > "$state/inputs.tgz" 2>"$state/connect.log"; then ready=true; break; fi
        sleep 4
    done
    if [[ $ready != true ]]; then cat "$state/connect.log" >&2; echo 'Forge candidate did not become ready.' >&2; exit 1; fi
    tar -xzf "$state/inputs.tgz"
    python3 scripts/build-search-artifact.py
    tar -czf - manifest.json search.sqlite | transfer upload
    ;;
activation)
    # The worker reports indexing and popup checks independently of publication.
    for ((i=0; i<120; i++)); do
        if curl -fsS --max-time 8 "https://guide.mailbeez.com/guide-release.json?activation=$run-$i" -o "$RUNNER_TEMP/active.json" &&
            jq -e --arg sha "$GITHUB_SHA" --arg run "$run" --arg builder "$INDEX_BUILDER" \
                'select(.v5==$sha and .run==$run and .builder==$builder and (.release | test("^[0-9]+$")))' "$RUNNER_TEMP/active.json"; then
            for path in / /de; do
                curl -fsS --max-time 20 --retry 2 "https://guide.mailbeez.com$path" -o "$RUNNER_TEMP/home.html"
                grep -Eiq '<h1([ >])' "$RUNNER_TEMP/home.html"
            done
            exit 0
        fi
        sleep 6
    done
    echo 'Forge did not activate this V5 revision and workflow attempt.' >&2
    exit 1
    ;;
verify)
    cd "$state/candidate"
    release=$(jq -er '.release | select(test("^[0-9]+$"))' job.json)
    live=false
    for ((i=0; i<60; i++)); do
        if curl -fsS --max-time 8 "https://guide.mailbeez.com/guide-release.json?check=$run-$i" -o active.json &&
            jq -e --arg id "$release" --arg sha "$GITHUB_SHA" --arg run "$run" \
                '.release==$id and .v5==$sha and .run==$run and .builder=="github-actions" and .search_index=="ready" and .search_check=="pending"' active.json >/dev/null; then
            live=true; break
        fi
        sleep 4
    done
    if [[ $live != true ]]; then echo "Forge did not activate release $release for $GITHUB_SHA" >&2; exit 1; fi
    export NODE_PATH="$state/browser/node_modules"
    CHROME_BIN=$(command -v google-chrome)
    export CHROME_BIN
    if ! node tests/search/live-release.cjs "$release" "$GITHUB_SHA"; then
        transfer failed
        exit 1
    fi
    transfer passed
    curl -fsS --retry 2 "https://guide.mailbeez.com/guide-release.json?verified=$run" |
        jq -e --arg id "$release" --arg sha "$GITHUB_SHA" --arg run "$run" \
            'select(.release==$id and .v5==$sha and .run==$run and .search_check=="passed")'
    ;;
*) exit 2 ;;
esac
