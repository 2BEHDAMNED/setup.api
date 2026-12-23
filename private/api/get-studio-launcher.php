<?php
    use anorrl\Deployer;
    
    $hash = Deployer::getLatestStudioHash();
    
    $data = file_get_contents(get_setup_versions("version-{$hash}-ANORRLStudioLauncher.exe"));
    
    set_content_type("application/octet-stream");
    set_attachment("ANORRLStudioLauncher.exe");
    exit($data);
    
?>