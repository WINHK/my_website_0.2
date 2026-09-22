# Chinese (Hong Kong) Localization Guide

## Overview
This project now supports English (en) and Chinese Hong Kong (zh-HK) languages. The localization is implemented using Laravel's translation system.

## How It Works

### Language Switching
Users can switch languages using the language switcher in the navbar:
- **Desktop**: Top-right corner (EN / 繁)
- **Mobile**: Bottom of the mobile menu

The language preference is stored in the session and persists across page navigation.

### Translation Files Location
```
resources/lang/
├── en/
│   └── messages.php          # English translations
└── zh-HK/
    └── messages.php          # Chinese (Hong Kong) translations
```

## Using Translations in Blade Templates

### Basic Usage
```blade
{{ __('messages.nav.home') }}          <!-- English: "Home" -->
                                       <!-- Chinese: "首頁" -->

{{ __('messages.general.welcome') }}   <!-- English: "Welcome" -->
                                       <!-- Chinese: "歡迎" -->
```

### In PHP/Controllers
```php
$text = __('messages.contact.thank_you');
```

### Shorthand with Translation Key Prefix
```blade
{{ __('messages.projects.title') }}
```

## Adding New Translations

### Step 1: Add English Translation
Edit `resources/lang/en/messages.php`:
```php
'new_section' => [
    'key1' => 'English text',
    'key2' => 'More English text',
]
```

### Step 2: Add Chinese Translation
Edit `resources/lang/zh-HK/messages.php`:
```php
'new_section' => [
    'key1' => '中文文本',
    'key2' => '更多中文文本',
]
```

### Step 3: Use in Templates
```blade
{{ __('messages.new_section.key1') }}
```

## Translation Categories

The translations are organized into logical sections:

- **nav**: Navigation menu items
- **auth**: Authentication-related text
- **general**: Common UI elements
- **home**: Home page content
- **projects**: Projects page content
- **contact**: Contact form labels
- **skills**: Skills page content
- **resume**: Resume/CV page
- **coursework**: Coursework page
- **admin**: Admin dashboard content

## Current Translation Status

### Completed ✅
- Navigation menu items
- Authentication buttons
- General UI elements
- Page titles
- Form labels
- Admin interface basics

### Needs Review & Updates
- Project descriptions (database content)
- Skill descriptions (database content)
- Coursework details (database content)
- Dynamic page content

## Best Practices

1. **Keep Keys Organized**: Use dot notation for nested structures
   ```php
   'section.subsection.key' => 'value'
   ```

2. **Use Descriptive Keys**: Make keys self-explanatory
   ```php
   // Good
   'contact.form.name_placeholder' => 'Enter your name'
   
   // Avoid
   'f1' => 'Enter your name'
   ```

3. **Avoid Hardcoded Text**: Always use translation keys
   ```blade
   <!-- Good -->
   {{ __('messages.nav.home') }}
   
   <!-- Avoid -->
   Home
   ```

4. **Translation Quality**: Current translations are auto-generated and should be reviewed by native speakers before production use.

## Updating Existing Translations

1. Open the relevant file (`resources/lang/en/messages.php` or `resources/lang/zh-HK/messages.php`)
2. Find the key you want to update
3. Modify the translation text
4. Test the changes in both languages

## Setting Default Language

Edit `.env` file:
```env
APP_LOCALE=en              # Default language (en or zh-HK)
APP_FALLBACK_LOCALE=en     # Fallback language
```

## Middleware Details

The `App\Http\Middleware\SetLocale` middleware:
- Checks for `lang` query parameter in URL
- Falls back to session language if available
- Uses config default if neither is set
- Validates against supported locales
- Stores selection in session

## Example URLs

```
/                      # Uses session language or default
/?lang=en              # Switch to English
/?lang=zh-HK           # Switch to Chinese (Hong Kong)
/projects?lang=en      # Switch language and navigate
```

## Future Enhancements

- [ ] Add more languages (Simplified Chinese, Japanese, etc.)
- [ ] Implement content localization in database models
- [ ] Add language-specific URLs (e.g., /en/, /zh-HK/)
- [ ] Create admin panel for managing translations
- [ ] Add auto-translation service integration
- [ ] Implement hreflang tags for SEO

## Tips for Quality Translations

1. **Context Matters**: Understand the context before translating
2. **Consistency**: Use consistent terminology across all translations
3. **Cultural Adaptation**: Hong Kong Chinese has unique terminology
4. **Proof Reading**: Have native speakers review before deploying
5. **Testing**: Test all UI elements in both languages

## Resources

- [Laravel Localization Documentation](https://laravel.com/docs/localization)
- [HTML lang attribute guide](https://www.w3.org/International/questions/qa-html-language-declarations)
- [Chinese language tag (Hong Kong)](https://en.wikipedia.org/wiki/IETF_language_tag#cite_note-BCP47-2)
