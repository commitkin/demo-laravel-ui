# Laravel UI and PHPUnit

[Commitkin](https://www.commitkin.com) runs downstream tests for library maintainers. This independent demo runs [Laravel UI’s original suite](https://github.com/laravel/ui/blob/abbdce01997d848a61a3b57b0bfef8a045ecf018/tests/AuthBackend/AuthenticatesUsersTest.php) against [the PHPUnit replay](https://github.com/commitkin/demo-phpunit). Neither project sponsors this demo.

The consumer is the git archive of laravel/ui abbdce01997d848a61a3b57b0bfef8a045ecf018 with its original export-ignored phpunit.xml.dist restored. Laravel UI did not commit a lock. We resolved its unchanged manifest with Composer 2.11.3 on PHP 8.5.13 using `composer update --with phpunit/phpunit:13.3.0 --prefer-dist --no-plugins --no-scripts`. The 116 other packages stay fixed. This reconstruction uses Laravel 13.46.0 and Testbench 11.4.0.

Run `vendor/bin/phpunit demo/LaravelUiSuiteTest.php`. A thin process test invokes the installed PHPUnit on tests/AuthBackend/AuthenticatesUsersTest.php, unmodified. PHP can stop while composing the class, before PHPUnit records a test. The outer test reports the real child output and exit status through JUnit. Success requires six test results with assertions from that file. The observer prints the loaded TestCase path, its SHA256 and the hash of the installed PHPUnit tree at shutdown. No runtime application behavior is inferred.

The control applies only the [Laravel UI fixture change](https://github.com/laravel/ui/pull/301) from eae09e57c0d4d66af387144b4fa3708e6b7d7516. It moves AuthenticatesUsers to a LoginController fixture in the test file.
