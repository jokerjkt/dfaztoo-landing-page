# D'Faztoo WordPress Theme

WordPress theme for D'Faztoo Pasta & Pastry - "Rasa Elite, Bayar Ngirit"

## Features

- Custom Post Type for Menu Items
- Custom Taxonomy for Menu Categories
- Customizer settings for WhatsApp, Instagram, Address
- Responsive design
- Mobile-friendly navigation
- Gallery with lightbox
- Testimonial section
- WhatsApp floating button
- SEO optimized

## Installation

1. Download or clone this repository
2. Upload the `wordpress` folder to `/wp-content/themes/`
3. Activate the theme in WordPress admin → Appearance → Themes
4. Customize settings in Appearance → Customize → D'Faztoo Settings

## Custom Post Type: Menu Items

The theme includes a custom post type called "Menu Items" with the following fields:

- **Price**: Menu item price (e.g., "15K")
- **Weight**: Portion size (e.g., "150gr / 250gr")
- **Ingredients**: List of ingredients
- **Heating Instructions**: How to prepare
- **Tags**: Best Seller, Must Try, etc.

## Menu Categories

You can organize menu items into categories:

- Pasta
- Pastry
- Others

## Customizer Settings

Go to **Appearance → Customize → D'Faztoo Settings** to configure:

- WhatsApp Number
- Instagram Username
- Address
- Halal Certificate Number

## Required Plugins (Optional)

- **Advanced Custom Fields**: For additional menu item fields
- **Yoast SEO**: For SEO optimization
- **WP Super Cache**: For performance

## Development

### File Structure

```
wordpress/
├── style.css              # Theme stylesheet with theme info
├── functions.php          # Theme functions
├── header.php             # Header template
├── footer.php             # Footer template
├── front-page.php         # Front page template
├── index.php              # Main template
├── page.php               # Page template
├── single.php             # Single post template
├── js/
│   └── script.js          # Main JavaScript
├── css/                   # Additional CSS (if needed)
├── img/                   # Theme images
├── inc/                   # Include files (if needed)
└── template-parts/        # Template parts (if needed)
```

### Adding Menu Items

1. Go to **Menu Items → Add New**
2. Enter the menu item name
3. Add description
4. Set featured image
5. Fill in the custom fields (Price, Weight, Ingredients, etc.)
6. Assign to a category
7. Publish

### Adding Testimonials

Testimonials are currently hardcoded in `front-page.php`. To make them dynamic, you can:

1. Create a custom post type for testimonials
2. Or use a plugin like "Testimonial Widget"

## Support

For support, contact:
- WhatsApp: 0817-0393-5133
- Instagram: @rizma_dfaztoo

## License

GPL v2 or later - [LICENSE](http://www.gnu.org/licenses/gpl-2.0.html)
