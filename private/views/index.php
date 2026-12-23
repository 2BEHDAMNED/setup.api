<?php
    use anorrl\Deployer;
    $versions = Deployer::getAllVersions();
?><!DOCTYPE html>
<html>
    <head>
        <title>anorrl deployhistory</title>
        <style>
            pre {
                display: block;
                margin-left: 25px;
            }
        </style>
    </head>
    <body>
        <h2>Hello welcome to the deploy history thingy</h2>
        <p>this is where uh clients are deployed and what not</p>
        <hr>
        <?php foreach($versions as $v): ?>
        
        <pre>New <?= $v->type->label() ?> version-<?= $v->hash ?> at <?= $v->date->format("d/m/Y H:i:s A") ?>, file version: <?= $v->version ?>, uploaded by: <?= $v->uploader ?>!</pre>        
        
        <?php endforeach ?>
    </body>
</html>