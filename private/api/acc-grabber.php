<?php
    use anorrl\Deployer;
    
    //if(!get_header("Accservicekey"))
    //    exit_http(404);
        
    //$key = get_header("Accservicekey");
    
    //if(strcmp("ACCServiceKeyILOVEANORRL", $key) != 0)
    //    exit_http(404);
        
    $hash = Deployer::getLatestACCHash() ?? "";
    if($hash == "")
        exit_http(404);
    
    if(str_contains($package, "Service"))
        $package = "ACCService";
    $package = (!str_starts_with($package, "-") ? $package : substr($package, 1));
    $requested = "version-{$hash}-{$package}";
    if(!str_ends_with($package, ".zip"))
        $requested .= ".zip";
    // use util recurse
    $requested = str_replace(["..", "/", "\\", "%"], "", $requested); // todo: add a filter
    
    $data = file_get_contents(get_setup_versions($requested));
    if(is_bool($data))
        exit_http(404);
    
    set_content_type("application/octet-stream");
    $return = !str_starts_with($package, "ACC") ? "ACC-{$package}" : $package;
    //set_attachment("$package.zip");
    exit($data);
?>