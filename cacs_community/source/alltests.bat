cd C:\xampp\htdocs\cacs_community\source
@start for /d %%X in (*) do @if exist %%X\alltests.php C:\xampp\php\phpunit %%X\alltests.php pause