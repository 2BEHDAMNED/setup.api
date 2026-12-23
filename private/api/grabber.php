<?php
    use anorrl\Deployer;
    $studio_hash = Deployer::getLatestStudioHash() ?? "";
    $player_hash = Deployer::getLatestPlayerHash() ?? "";
    
    if(!(strcmp($hash, $studio_hash) == 0 || strcmp($hash, $player_hash) == 0))
        exit_http(404);
    
    $requested = "version-{$hash}-{$package}";
    // use util recurse
    $requested = str_replace(["..", "/", "\\", "%"], "", $requested); // todo: add a filter
    
    $data = file_get_contents(get_setup_versions($requested));
    if(is_bool($data))
        exit_http(404);
    
    set_content_type("application/octet-stream");
    set_attachment($requested);
    exit($data);
    
?>