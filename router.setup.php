<?php
    use anorrl\Deployer;
    $hash = Deployer::getLatestStudioHash();
    
    function r(string $request, $uri, $path) {
        route($request, $uri, $path, false);
    }
    
    r("GET", "/", "/private/views/index.php");
    r("GET", "/versionStudio", "/private/api/version_studio.php");
    r("GET", "/version", "/private/api/version.php");
    r("GET", "/version-[*:hash]-[*:package]", "/private/api/grabber.php");
    r("GET", "/cdn.txt", "/private/api/cdn.txt");
    r("GET", "/ANORRLStudioLauncher.exe", "/private/api/get-studio-launcher.php");
    route("GET", "/ANORRLPlayerLauncher.exe", "/private/api/get-player-launcher.php");
    
    r("GET", "/ACC[*:package]", "/private/api/acc-grabber.php");
?>