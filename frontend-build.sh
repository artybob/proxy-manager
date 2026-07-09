#!/bin/bash
docker run --rm -v $(pwd):/app -w /app node:22-alpine sh -c "npm install && npm run build"
if [ $? -eq 0 ]; then
    echo "OK"
    ls -la public/build/
else
    echo "ERROR"
    exit 1
fi
