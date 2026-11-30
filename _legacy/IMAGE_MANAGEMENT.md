# Image Management System

Your portfolio now includes a complete image management system that allows you to upload custom images without removing or overwriting the original images.

## How to Use

### Access the Admin Panel

1. Go to your portfolio site
2. Click **"Manage Images"** in the header (top right)
3. Or navigate directly to: `admin-images.php`

### Upload a New Image

1. **Select Category** - Choose between:
   - **Profile Images** - Your profile and hero section photos
   - **Portfolio Images** - Project showcase images

2. **Select Image to Replace** - Once you pick a category, a list of available images appears

3. **Choose Your Image File**
   - Supported formats: JPEG, PNG, WebP, GIF
   - Max file size: 5MB
   - Click "Browse" and select your file

4. **Upload** - Click the upload button and wait for confirmation

### What Happens After Upload

- ✅ Your new image is uploaded to `assets/uploads/[category]/`
- ✅ The portfolio automatically serves your new image instead of the original
- ✅ Original images remain untouched in `assets/img/[category]/`
- ✅ Status shows as **"Uploaded"** (green badge)

### Revert to Original

If you want to go back to the original image:

1. Go to the Image Management panel
2. Find the image with the **"Uploaded"** status
3. Click the **"Revert to Original"** button
4. Confirm the action

The uploaded version will be deleted and the original will be served again.

## Directory Structure

```
assets/
├── img/                    # Original images (never modified)
│   ├── profile/           
│   ├── portfolio/         
│   └── ...
├── uploads/               # Your uploaded images (new)
│   ├── profile/           # Profile images you upload
│   └── portfolio/         # Portfolio images you upload
└── ...
```

## Image Categories & Filenames

### Profile Images
- `profile-1.webp` - Hero section image
- `profile-square-2.webp` - Square profile photo in About section

### Portfolio Images
- `portfolio-1.webp` - Web Application project
- `portfolio-2.webp` - SaaS Platform project
- `portfolio-4.webp` - Strategy project
- `portfolio-5.webp` - Additional portfolio image
- `portfolio-7.webp` - Project Management project
- `portfolio-8.webp` - Additional portfolio image
- `portfolio-10.webp` - Design System project
- `portfolio-11.webp` - Mobile-First Framework project

## Recommended Image Sizes

For best results, upload images with these dimensions:

**Profile Images:**
- `profile-1.webp`: 600×600px or higher
- `profile-square-2.webp`: 400×400px or higher

**Portfolio Images:**
- All portfolio images: 800×600px or higher

## File Management

- **Upload Directory**: `assets/uploads/`
- **Original Directory**: `assets/img/`
- **Max Upload Size**: 5MB per file
- **Supported Formats**: JPG, PNG, WebP, GIF

## Troubleshooting

### Images Not Uploading?

1. Check file size (must be less than 5MB)
2. Verify file format (JPG, PNG, WebP, or GIF only)
3. Ensure the uploads directory is writable
4. Check your server's file upload permissions

### Old Image Still Shows?

1. Hard refresh your browser (Ctrl+Shift+R on Windows, Cmd+Shift+R on Mac)
2. Clear your browser cache
3. Check that the file upload was successful in the admin panel

### Need More Help?

The system automatically validates:
- File type (checks actual file content, not just extension)
- File size (max 5MB)
- Directory permissions
- File uploads are atomic (all-or-nothing)

## Technical Details

The system uses:
- **PHP 5.6+** for server-side processing
- **finfo** extension for file type validation
- **Responsive design** with Bootstrap 5
- **Marine blue theme** consistent with your portfolio
- **Automatic fallback** to original images if uploads don't exist
