<?php
    use anorrl\Deployer;
    
    if(!ARLAUTH)
        exit_http(503);
    
    $hash = Deployer::getLatestPlayerHash();
    
    $data = file_get_contents(get_setup_versions("version-{$hash}-ANORRLPlayerLauncher.exe"));
    
    set_content_type("application/octet-stream");
    set_attachment("ANORRLPlayerLauncher.exe");
    exit($data);
    
?>