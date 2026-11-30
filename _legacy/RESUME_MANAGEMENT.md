# Resume Management System

## Overview

Your portfolio now includes a complete dynamic resume management system that allows you to update your education and work experience without touching any code or HTML files.

## Features

### 1. **Work Experience Management**
- Add, edit, or delete job positions
- For each position, manage:
  - **Company/Title**: Organization and role name
  - **Period**: Duration (e.g., "Current", "2+ Years", "2020-2022")
  - **Position/Role**: Specific job title
  - **Description**: Main responsibilities and achievements
  - **Key Highlights**: Bullet points of accomplishments (one per line)

### 2. **Education Management**
- Add, edit, or delete educational qualifications
- For each education entry, manage:
  - **School/Institution**: University or training provider name
  - **Period**: Timeline (e.g., "Recent", "Completed", "Ongoing")
  - **Degree/Certification**: Title of qualification
  - **Description**: Brief overview of studies or training

### 3. **Real-time Display**
- All changes to resume data are immediately reflected on your portfolio page
- The resume section on `index.php` automatically loads and displays all entries
- Timeline animations remain intact with proper staggered delays

## How to Use

### Accessing the Resume Admin Panel

1. Visit your portfolio's index page: `http://localhost/index.php`
2. Look for the **Resume** button in the header (top-right corner)
3. Click it to access the admin panel

**Or navigate directly to:** `http://localhost/admin-resume.php`

### Adding Work Experience

1. Scroll to the **Work Experience** section
2. Fill in the form:
   - **Company/Title**: e.g., "Senior Project Manager"
   - **Period**: e.g., "Current" or "2+ Years"
   - **Position/Role**: e.g., "Full-Stack Project Delivery Lead"
   - **Description**: Main job responsibilities
   - **Key Highlights**: Add achievements, one per line:
     ```
     Managed 30+ successful product launches
     Led teams of 5-15 members
     Implemented Agile framework
     ```
3. Click **Add/Update Work Experience**
4. Refresh your portfolio page - the new entry appears in the timeline!

### Adding Education

1. Scroll to the **Education** section
2. Fill in the form:
   - **School/Institution**: e.g., "Professional Certifications"
   - **Period**: e.g., "Recent"
   - **Degree/Certification**: e.g., "Certified Scrum Master (CSM)"
   - **Description**: Brief overview
3. Click **Add/Update Education**
4. Your portfolio page automatically updates!

### Editing Entries

- To edit an existing entry, fill in the same form and submit
- The system checks the ID and updates the existing entry
- If you need to delete before re-adding, use the Delete button

### Deleting Entries

1. Scroll to **Current Experiences** or **Current Education**
2. Find the entry you want to remove
3. Click the **Delete** button
4. Confirm the deletion
5. The entry is immediately removed from your portfolio

## File Structure

```
EasyFolio/
├── admin-resume.php              # Resume management interface
├── data/
│   └── resume-data.json          # Your resume data (auto-updated)
├── index.php                      # Portfolio displays this data
└── includes/
    └── image-utils.php
```

## Data Storage

Your resume data is stored in **`data/resume-data.json`**. This is a simple JSON file that looks like:

```json
{
  "workExperience": [
    {
      "id": 1,
      "company": "Senior Project Manager",
      "period": "Current",
      "position": "Full-Stack Project Delivery Lead",
      "description": "...",
      "highlights": ["...", "..."]
    }
  ],
  "education": [...]
}
```

**Note:** You don't need to manually edit this file. Use the admin panel to make changes.

## Tips & Best Practices

### Work Experience Tips

- **Keep descriptions concise**: 1-2 sentences maximum
- **Highlights should be impactful**: Use numbers, percentages, and metrics
- **Period field is flexible**: Use "Current", "2020-2022", "2+ Years", etc.
- **Order matters**: Entries display in the order you created them (newest first)

### Education Tips

- **Period examples**: "Recent", "Ongoing", "Completed", "2023", "2020-2021"
- **Certifications come first**: List professional certs above degrees
- **Keep it relevant**: Include only education relevant to your field
- **Add descriptions**: Help readers understand why it's important

## FAQ

**Q: Can I change the order of experiences?**
A: Currently, entries display in the order they were added. Delete and re-add in the desired order, or ask for a drag-and-drop feature.

**Q: What if I accidentally delete something?**
A: Use your browser's back button immediately, or manually re-add the entry using the form.

**Q: Can I export my resume data?**
A: Download the `data/resume-data.json` file directly as a backup. Copy its contents to save as a .txt file.

**Q: Do I need a database?**
A: No! Your resume data is stored as a simple JSON file. No database setup required.

**Q: Can I customize the resume section layout?**
A: The layout is controlled by `assets/css/main.css`. The `.resume` section CSS controls styling and animations.

## Troubleshooting

### Changes not appearing?

1. Hard refresh your browser: **Ctrl+Shift+R** (Windows/Linux) or **Cmd+Shift+R** (Mac)
2. Clear browser cache
3. Check that `data/resume-data.json` has write permissions
4. Ensure `data/` directory exists

### Getting permission errors?

1. The `data/` directory must be writable by your web server
2. On Windows with PHP built-in server: usually works automatically
3. On Linux/Mac servers: run `chmod 755 data/` in terminal

### Lost all data?

1. Check if `data/resume-data.json` still exists
2. If deleted, the system recreates default data automatically on next admin panel access
3. Your backup is the browser's network tab showing previous requests

## Advanced Customization

### Adding New Fields

To add fields like "Location" or "Company Logo", edit:
- `admin-resume.php` - Add form input fields
- `data/resume-data.json` - Add data fields
- `index.php` - Display new fields in timeline

### Changing Timeline Styling

Edit `assets/css/main.css` and search for `.resume` section to customize colors, spacing, animations.

### Exporting to PDF

Your portfolio page with the resume is already printer-friendly. Use browser Print → Save as PDF for a resume PDF.

## Support

For questions or issues:
1. Check the troubleshooting section above
2. Review the main `Readme.txt` in your project root
3. Inspect browser console (F12 → Console tab) for error messages
4. Check `data/resume-data.json` manually to verify data is saved

---

**Version:** 1.0  
**Last Updated:** November 2025  
**System:** Dynamic JSON-based resume management
