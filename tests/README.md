# Tests

Unit tests for the order-received notice and for the check on the bank's response (`authenticate_response()`). They run without WordPress, WooCommerce or a database. They are not part of the wordpress.org release: `.distignore` keeps this folder and the Composer files out of it.

You need PHP 7.4 or newer and Composer. In the plugin folder, run:

    composer install
    vendor/bin/phpunit
