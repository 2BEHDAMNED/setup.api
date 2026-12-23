<?php
    use anorrl\Deployer;
    $hash = Deployer::getLatestPlayerHash();
    
    echo "version-{$hash}";
?>