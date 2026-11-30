<?php
/**
 * Export site as a static snapshot suitable for Netlify
 * - Renders PHP pages with $STATIC_EXPORT = true
 * - Copies assets and uploaded images into `dist/`
 * - Produces a zip: export-netlify-YYYYmmdd-HHMMSS.zip
 */

function rr_copy($src, $dst) {
	$dir = opendir($src);
	@mkdir($dst, 0755, true);
	while(false !== ($file = readdir($dir))) {
		if (($file !== '.') && ($file !== '..')) {
			$s = $src . DIRECTORY_SEPARATOR . $file;
			$d = $dst . DIRECTORY_SEPARATOR . $file;
			if (is_dir($s)) {
				rr_copy($s, $d);
			} else {
				copy($s, $d);
			}
		}
	}
	closedir($dir);
}

function export_site($opts = []) {
	$root = realpath(__DIR__ . '/../');
	chdir($root);

	$distDir = $root . '/dist';
	// clear or create dist
	if (is_dir($distDir)) {
		// remove recursively (simple)
		$it = new RecursiveDirectoryIterator($distDir, RecursiveDirectoryIterator::SKIP_DOTS);
		$files = new RecursiveIteratorIterator($it, RecursiveIteratorIterator::CHILD_FIRST);
		foreach($files as $file) {
			if ($file->isDir()) rmdir($file->getRealPath()); else unlink($file->getRealPath());
		}
		@rmdir($distDir);
	}
	mkdir($distDir, 0755, true);

	// Copy public assets used by frontend
	$copyPaths = ['assets', 'vendor', 'portfolio-details.html', 'portfolio-details.php', 'service-details.html', 'starter-page.html'];
	$exclude = [];
	if (!empty($opts['exclude']) && is_array($opts['exclude'])) {
		// normalize
		foreach ($opts['exclude'] as $e) {
			$exclude[] = trim(str_replace(['\\','/'], DIRECTORY_SEPARATOR, ltrim($e, DIRECTORY_SEPARATOR)), DIRECTORY_SEPARATOR);
		}
	}

	foreach ($copyPaths as $p) {
		// skip if in exclude list
		$pNorm = trim($p, DIRECTORY_SEPARATOR);
		$skip = false;
		foreach ($exclude as $ex) {
			if ($ex === $pNorm || strpos($pNorm, $ex) === 0) { $skip = true; break; }
		}
		if ($skip) continue;

		$src = $root . DIRECTORY_SEPARATOR . $p;
		if (!file_exists($src)) continue;
		$dst = $distDir . DIRECTORY_SEPARATOR . basename($p);
		if (is_dir($src)) {
			rr_copy($src, $dst);
		} else {
			copy($src, $dst);
		}
	}

	// Render index.php with export flag
	ob_start();
	// make exporter-friendly flag
	$STATIC_EXPORT = true;
	// provide minimal server vars
	if (!isset($_SERVER['SCRIPT_NAME'])) $_SERVER['SCRIPT_NAME'] = '/index.php';
	if (!isset($_SERVER['REQUEST_URI'])) $_SERVER['REQUEST_URI'] = '/index.php';
	include $root . '/index.php';
	$html = ob_get_clean();
	file_put_contents($distDir . '/index.html', $html);

	// Render portfolio detail pages from data/content-data.json
	$contentDataFile = $root . '/data/content-data.json';
	if (file_exists($contentDataFile)) {
		$json = file_get_contents($contentDataFile);
		$loaded = json_decode($json, true);
		if ($loaded && !empty($loaded['portfolio'])) {
			foreach ($loaded['portfolio'] as $p) {
				// set GET id and capture portfolio-details.php output
				$_GET['id'] = $p['id'];
				ob_start();
				include $root . '/portfolio-details.php';
				$detailHtml = ob_get_clean();
				$detailPath = $distDir . DIRECTORY_SEPARATOR . 'portfolio-' . $p['id'] . '.html';
				file_put_contents($detailPath, $detailHtml);
			}
		}
	}

	// Create zip if ZipArchive is available
	if (class_exists('ZipArchive') && extension_loaded('zip')) {
		$zipName = $root . '/export-netlify-' . date('Ymd-His') . '.zip';
		$zip = new ZipArchive();
		if ($zip->open($zipName, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== TRUE) {
			echo "Could not create zip file: $zipName\n";
			return false;
		}

		$it = new RecursiveDirectoryIterator($distDir, RecursiveDirectoryIterator::SKIP_DOTS);
		$files = new RecursiveIteratorIterator($it, RecursiveIteratorIterator::SELF_FIRST);
		foreach ($files as $file) {
			$filePath = $file->getRealPath();
			$localPath = substr($filePath, strlen($distDir) + 1);
			// check if localPath should be excluded (based on opts exclude relative to dist root)
			$skipLocal = false;
			foreach ($exclude as $ex) {
				if ($ex === '') continue;
				// if exclusion path is inside dist (e.g., assets/uploads)
				if (strpos($localPath, $ex) === 0) { $skipLocal = true; break; }
			}
			if ($skipLocal) continue;
			if ($file->isDir()) {
				$zip->addEmptyDir($localPath);
			} else {
				$zip->addFile($filePath, $localPath);
			}
		}
		$zip->close();

		echo "Export complete. Dist folder: $distDir\n";
		echo "Zip created: $zipName\n";
		return $zipName;
	}

	// Zip extension not available — still return dist path and try tar.gz fallback
	echo "Export complete. Dist folder: $distDir\n";
	echo "Note: PHP Zip extension not available; attempting tar.gz fallback.\n";

	// Try PharData tar.gz fallback if available (will create export-netlify-YYYYmmdd-HHMMSS.tar.gz)
	if (class_exists('PharData') && extension_loaded('zlib')) {
		try {
			$tmpTar = $root . '/export-netlify-' . date('Ymd-His') . '.tar';
			$phar = new PharData($tmpTar);
			$it = new RecursiveDirectoryIterator($distDir, RecursiveDirectoryIterator::SKIP_DOTS);
			$files = new RecursiveIteratorIterator($it, RecursiveIteratorIterator::SELF_FIRST);
			foreach ($files as $file) {
				$filePath = $file->getRealPath();
				$localPath = substr($filePath, strlen($distDir) + 1);
				// check exclude
				$skipLocal = false;
				foreach ($exclude as $ex) {
					if ($ex === '') continue;
					if (strpos($localPath, $ex) === 0) { $skipLocal = true; break; }
				}
				if ($skipLocal) continue;
				if ($file->isDir()) continue; // directories added implicitly
				$phar->addFile($filePath, $localPath);
			}
			// compress to gzip (creates .tar.gz)
			$phar->compress(Phar::GZ);
			$gzPath = $tmpTar . '.gz';
			// remove the uncompressed tar if exists
			@unlink($tmpTar);
			echo "Tarball created: $gzPath\n";
			return $gzPath;
		} catch (Exception $e) {
			echo "Tarball creation failed: " . $e->getMessage() . "\n";
			// fallthrough to return dist path
		}
	}

	echo "Note: PharData or zlib not available; ZIP or tar.gz could not be created. Please compress the 'dist/' folder manually.\n";
	return $distDir;
}

// If script executed directly, run export
if (php_sapi_name() === 'cli' && realpath($argv[0]) === __FILE__) {
	export_site();
}
