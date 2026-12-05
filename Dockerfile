FROM php:8.3-cli

RUN apt-get update && apt-get install -y \
    python3 \
    python3-pip \
    python3-venv \
    git \
    curl \
    nano \
    && rm -rf /var/lib/apt/lists/*

WORKDIR /aoc

CMD ["bash"]
