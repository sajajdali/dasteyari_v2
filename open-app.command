#!/bin/zsh
export PATH="/opt/homebrew/opt/php@8.5/bin:/opt/homebrew/opt/postgresql@16/bin:$PATH"
cd /Applications/XAMPP/xamppfiles/htdocs/github/dasteyari_app
if ! lsof -nP -iTCP:8888 -sTCP:LISTEN >/dev/null 2>&1; then
  php artisan serve --host=127.0.0.1 --port=8888 >/tmp/dasteyari-artisan-serve.log 2>&1 &
  php -S '[::1]:8888' vendor/laravel/framework/src/Illuminate/Foundation/resources/server.php >/tmp/dasteyari-artisan-serve-v6.log 2>&1 &
  sleep 2
fi
open -a Safari 'http://127.0.0.1:8888/'
