<?php
    use anorrl\Deployer;
    $versions = Deployer::getAllVersions();

	$region = strtoupper($_SERVER['HTTP_CF_IPCOUNTRY'] ?? 'GB');
	$country = in_array($region, ['XX', 'T1', ''], true) ? 'GB' : $region;
	$locale = Locale::composeLocale([
		'language' => 'en',
		'region'   => $country,
	]);
	$tzName = $_SERVER['HTTP_CF_TIMEZONE'] ?? '';
	if ($tzName === '' || !in_array($tzName, timezone_identifiers_list(), true)) {
		$countryZones = DateTimeZone::listIdentifiers(DateTimeZone::PER_COUNTRY, $country);
		$tzName = $countryZones[0] ?? 'UTC';
	}

	$timezone = new DateTime()->setTimezone(new DateTimeZone($tzName))->format('T');
?><!DOCTYPE html>
<html>
    <head>
        <title>.anorrl deploy-history</title>
        <style>
            table[versions] {
                border-collapse: collapse;
				margin: 5px auto;
			}

			table[versions] td, table[versions] tr {
				text-align: center;
				vertical-align: middle;
			}

			table[versions] tr[header] td {
				padding: 5px;
			}

			table[versions] tr[header] {
				border: none !important;
				cursor: unset !important;
				user-select: none;
				background: none !important;
				color: black !important;
			}

			td {
				padding: 5px 15px;
			}

			table[versions] tr:hover {
				background: #666;
				color: white;
				border: 1px solid black;
				margin: -1px;
				cursor: pointer;
			}

			table[versions] tr:active {
				background: #AAA;
			}
        </style>
    </head>
    <body>
        <div style="position: fixed;width: 100%;background: white;top: 0;">
			
			<h2>Hello welcome to the deploy history thingy</h2>
			<p>this is where uh clients are deployed and what not</p>
			<table style="text-align: center;">
				<tr header>
					<td align="center">
						<strong>.icon</strong>
					</td>
					<td align="center">
						<strong>.type</strong>
					</td></tr>
				</tr>
				<tr>
					<td><img src="/images/icons/Player.png" width="24"></td><td>Player</td>
				</tr>
				<tr>
					<td><img src="/images/icons/Studio.png" width="24"></td><td>Studio</td>
				</tr>
				<tr>
					<td><img src="/images/icons/ACCService.png" width="24"></td><td>ACCService</td>
				</tr>
			</table>
			<marquee>hi how are you</marquee>
			<hr>
		</div>
		<table versions style="margin-top: 300px;">
			<tr header>
				<td align="center">
					<strong>.type</strong>
				</td>
				<td align="center">
					<strong>.hash</strong>
				</td>
				<td align="center">
					<strong>.publish_date (<?= $timezone ?>)</strong>
				</td>
				<td align="center">
					<strong>.version</strong>
				</td>
				<td align="center">
					<strong>.uploader</strong>
				</td>
			</tr>
<?php foreach($versions as $v): ?>
			<?php
				$date = strtoupper(IntlDateFormatter::formatObject(
					$v->date->setTimezone(new DateTimeZone($tzName)),
					'dd/MM/yyyy HH:mm:ss a',
					$locale
				));
			?>
			<tr>
				<td><img title="<?= $v->type->label() ?>" src="/images/icons/<?= $v->type->label() ?>.png" width="24"></td>
				<td><pre>version-<?= $v->hash ?></pre></td>
				<td style="font-style: italic"><pre><?= $date // ?></pre></td>
				<td style="font-weight: bold;"><pre><?= $v->version ?></pre></td>
				<td>
					<a href="/images/uploader/<?= $v->uploader ?>.png">
						<img src="/images/uploader/<?= $v->uploader ?>.png" title="&quot;<?= $v->uploader ?>&quot; is the uploader!" width="24">
					</a>
				</td>
			</tr>
<?php endforeach ?>
		</table>
    </body>
</html>