# Artisan
alias art="php artisan"

# Switch to project directory
alias rc-www='cd /var/www'
alias vw='cd /var/www'

# Artisan Tinker
alias rc-tinker='rc-www && php artisan tinker'
alias tink='vw && php artisan tinker'

# Composer
alias dump='composer dump-autoload -o'

# Testing
alias t='./vendor/bin/phpunit -d --debug zend.enable_gc=0'
alias th='./vendor/bin/phpunit -h -d zend.enable_gc=0'
alias tf='./vendor/bin/phpunit --testsuite feature -d zend.enable_gc=0'
alias tu='./vendor/bin/phpunit --testsuite unit -d zend.enable_gc=0'

# Xdebug
alias xoff='sudo phpdismod -s cli xdebug; sudo service apache2 restart'
alias xon='sudo phpenmod -s cli xdebug; sudo service apache2 restart'
alias xstatus='php -m'

# Listen to logs
alias rc-laravel-log='less -S /var/www/storage/logs/laravel.log'

# Wizard
alias rc-wizard='rc-www && php artisan rewardcloud:management-hub.wizard'
alias wizard=rc-wizard


