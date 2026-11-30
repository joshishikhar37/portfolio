<?php
/**
 * Image Utility Functions
 * Handles serving the correct image (uploaded or original)
 */

/**
 * Get the correct image URL, preferring uploaded version
 * 
 * @param string $category Category of image (profile, portfolio, etc)
 * @param string $imageName Original filename
 * @return string Path to image (uploaded or original)
 */
function getImagePath($category, $imageName) {
    $uploadPath = "assets/uploads/$category/$imageName";
    $originalPath = "assets/img/$category/$imageName";
    
    // Prefer uploaded version if it exists
    if (file_exists($uploadPath)) {
        return $uploadPath;
    }
    
    return $originalPath;
}

/**
 * Check if an image has been uploaded (custom version exists)
 * 
 * @param string $category Category of image
 * @param string $imageName Original filename
 * @return bool True if uploaded version exists
 */
function isImageUploaded($category, $imageName) {
    $uploadPath = "assets/uploads/$category/$imageName";
    return file_exists($uploadPath);
}
?>
