<?php
    use anorrl\Deployer;
    $hash = Deployer::getLatestStudioHash();
    
    echo "version-{$hash}";
?>