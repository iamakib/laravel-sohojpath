# অধ্যায় ০৩: ডেভেলপমেন্ট এনভায়রনমেন্ট ও VS Code সেটআপ

বই "লারাভেল সহজপাঠ"-এর অধ্যায় ০৩-এর সব কোড, বইয়ের ক্রমে।

### ১. টার্মিনাল

```bash
$ php -v
PHP 8.5.x (cli) ...
$ composer -V
Composer version 2.x.x
$ laravel --version
Laravel Installer 5.x.x
$ node -v
v22.x.x
```

### ২.

```powershell
$ Set-ExecutionPolicy Bypass -Scope Process -Force
$ [System.Net.ServicePointManager]::SecurityProtocol = [System.Net.ServicePointManager]::SecurityProtocol -bor 3072
$ iex ((New-Object System.Net.WebClient).DownloadString('https://php.new/install/windows/8.5'))
```

### ৩.

```powershell
$ powershell -ExecutionPolicy Bypass -c "irm https://laravel.com/install.ps1 | iex"
```

### ৪. টার্মিনাল

```bash
# macOS
$ /bin/bash -c "$(curl -fsSL https://php.new/install/mac/8.5)"
# Linux
$ /bin/bash -c "$(curl -fsSL https://php.new/install/linux/8.5)"
# Laravel Installer (macOS ও Linux)
$ curl -fsSL https://laravel.com/install.sh | sh
```
