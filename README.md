# JSON 2 INI

This is a simple application to convert JSON to INI format.

## Installation

### Debian

**Latest:**
```bash
cd /tmp && curl -sLO https://raw.githubusercontent.com/fewe-dev/j2i/refs/heads/master/build/linux/j2i.deb && sudo dpkg -i j2i.deb
```

**Specific version:**
```bash
cd /tmp && curl -sLO https://raw.githubusercontent.com/fewe-dev/j2i/refs/tags/1.0.0/build/linux/j2i.deb && sudo dpkg -i j2i.deb
```

## Development

### Phar ###

**Install**
```bash
composer global require humbug/box
```
**Compile**
```bash
~/.config/composer/vendor/bin/box compile
```

### Binary ###

**Install**
```bash
composer global require phpacker/phpacker
```
**Compile**
```bash
~/.config/composer/vendor/bin/phpacker build all --src=./build/j2i.phar --dest=./build/
```

### Debian package ###

**Compile**
```bash
cd build/linux && mkdir -p debian/usr/bin && cp linux-x64 debian/usr/bin/j2i && dpkg-deb --build debian j2i.deb && rm -rf debian/usr && cd ../..
```
