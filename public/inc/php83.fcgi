#!/bin/sh
# このサイトだけ PHP 8.3 で動かすためのラッパー（.htaccess の FCGIWrapper から呼ばれる）
exec /usr/bin/php-fcgi8.3
