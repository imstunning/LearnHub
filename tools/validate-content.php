<?php
// Standalone PHP CLI, no framework or DB required.
require __DIR__.'/../app/Libraries/ContentCatalog.php';
try {
    $plan=(new App\Libraries\ContentCatalog(dirname(__DIR__)))->plan();
    foreach($plan as $table=>$rows) echo $table.': '.count($rows).PHP_EOL;
    echo 'PASS: internal JSON, references, asset hashes and seed mapping built.'.PHP_EOL;
} catch(Throwable $e) {fwrite(STDERR,'FAIL: '.$e->getMessage().PHP_EOL);exit(1);}
