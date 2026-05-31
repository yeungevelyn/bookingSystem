#environment
PHP 8+
Apache
MAMP/XAMPP

## Apache Configuration

Enable Apache mod_rewrite and AllowOverride.

In httpd.conf:

LoadModule rewrite_module modules/mod_rewrite.so

And:

<Directory "...">
    AllowOverride All
</Directory>


Place the project inside htdocs and access:

http://localhost:8888/bookingSystem/public/login

The project uses a front controller pattern with URL rewriting.
All requests are redirected to public/index.php.