# 🚀 Quick Reference - Chinese (HK) Localization

## Basic Usage

```blade
<!-- In any Blade template -->
{{ __('messages.section.key') }}

<!-- Examples -->
{{ __('messages.nav.home') }}              <!-- "Home" / "首頁" -->
{{ __('messages.contact.send') }}          <!-- "Send Message" / "發送訊息" -->
{{ __('messages.admin.dashboard') }}       <!-- "Dashboard" / "儀表板" -->
```

## Current Translation Keys

### Navigation
```blade
{{ __('messages.nav.home') }}              <!-- Home / 首頁 -->
{{ __('messages.nav.about') }}             <!-- About / 關於 -->
{{ __('messages.nav.projects') }}          <!-- Projects / 項目 -->
{{ __('messages.nav.skills') }}            <!-- Skills / 技能 -->
{{ __('messages.nav.contact') }}           <!-- Contact / 聯絡 -->
```

### General UI
```blade
{{ __('messages.general.welcome') }}       <!-- Welcome / 歡迎 -->
{{ __('messages.general.submit') }}        <!-- Submit / 提交 -->
{{ __('messages.general.cancel') }}        <!-- Cancel / 取消 -->
{{ __('messages.general.delete') }}        <!-- Delete / 刪除 -->
{{ __('messages.general.save') }}          <!-- Save / 保存 -->
{{ __('messages.general.error') }}         <!-- Error / 錯誤 -->
```

### Language Selection
```blade
{{ __('messages.general.english') }}       <!-- English / 英文 -->
{{ __('messages.general.chinese_hk') }}    <!-- Chinese (HK) / 中文（香港） -->
```

## Switching Languages

### For Users
Click language button in navbar:
- **Desktop**: Top-right (EN / 繁)
- **Mobile**: Bottom of menu

### Programmatically
```php
// In controller/blade
app()->setLocale('zh-HK');
$text = __('messages.nav.home');  // "首頁"
```

### URL-based
```
/?lang=en      <!-- English -->
/?lang=zh-HK   <!-- Chinese (HK) -->
```

## Adding New Translations

### Step 1: English
Edit `resources/lang/en/messages.php`
```php
'new_section' => [
    'my_key' => 'English text',
]
```

### Step 2: Chinese
Edit `resources/lang/zh-HK/messages.php`
```php
'new_section' => [
    'my_key' => '中文文本',
]
```

### Step 3: Use
```blade
{{ __('messages.new_section.my_key') }}
```

## Conditional Content

```blade
<!-- Show different content based on language -->
@if (app()->getLocale() === 'zh-HK')
    <p>香港特有的內容</p>
@else
    <p>English-specific content</p>
@endif

<!-- Using helper -->
@if (LocaleHelper::isChineseHK())
    <!-- Chinese HK content -->
@endif
```

## Current Translation Coverage

| Category | Status |
|----------|--------|
| Navigation | ✅ Complete |
| Authentication | ✅ Complete |
| General UI | ✅ Complete |
| Admin Panel | ✅ Complete |
| Forms | ⚠️ Partial |
| Database Content | ❌ Needs Custom Implementation |

## Files to Edit

**To add translations:**
- `resources/lang/en/messages.php` (English)
- `resources/lang/zh-HK/messages.php` (Chinese HK)

**To use translations:**
- Any `.blade.php` file: Use `{{ __('messages.key') }}`

**Language switcher UI:**
- `resources/views/partials/navbar.blade.php`

## Helper Functions

```php
use App\Helpers\LocaleHelper;

LocaleHelper::current()        // 'en' or 'zh-HK'
LocaleHelper::isChineseHK()    // true if Chinese
LocaleHelper::isEnglish()      // true if English
LocaleHelper::displayName()    // 'English' or 'Chinese (Hong Kong)'
LocaleHelper::nativeName()     // 'English' or '中文（香港）'
```

## Testing

```bash
# Visit these URLs to test
http://localhost:8000/?lang=en      # English
http://localhost:8000/?lang=zh-HK   # Chinese

# In Tinker (php artisan tinker)
>>> app()->setLocale('zh-HK')
>>> __('messages.nav.home')
=> '首頁'
```

## Translation Structure

```
resources/lang/
├── en/
│   └── messages.php
│       ├── nav.home => 'Home'
│       ├── nav.about => 'About'
│       ├── auth.login => 'Log in'
│       └── ...
└── zh-HK/
    └── messages.php
        ├── nav.home => '首頁'
        ├── nav.about => '關於'
        ├── auth.login => '登入'
        └── ...
```

## Tips

1. **Always use translation keys** - Never hardcode text
2. **Consistent terminology** - Use same terms across translations
3. **Test both languages** - Ensure layout works with both
4. **Hong Kong Chinese** - Uses Traditional characters, not Simplified
5. **Review with natives** - Have HK speakers check before deploy

## Documentation

- **Full Guide**: `TRANSLATION_GUIDE.md`
- **Examples**: `IMPLEMENTATION_EXAMPLE.md`
- **Setup Info**: `LOCALIZATION_SETUP_SUMMARY.md`
- **This File**: `QUICK_REFERENCE.md`

## Common Patterns

```blade
<!-- Form labels -->
<label>{{ __('messages.contact.name') }}</label>

<!-- Button text -->
<button>{{ __('messages.general.submit') }}</button>

<!-- Page titles -->
<h1>{{ __('messages.projects.title') }}</h1>

<!-- Links -->
<a href="{{ route('projects.index') }}">
    {{ __('messages.nav.projects') }}
</a>

<!-- Dynamic content -->
<p>{{ __('messages.home.welcome_title') }}</p>
```

## Troubleshooting

**Translation not showing?**
- Check spelling of key: `__('messages.section.key')`
- Verify key exists in both language files
- Clear Laravel cache: `php artisan cache:clear`

**Language not switching?**
- Check URL has `?lang=en` or `?lang=zh-HK`
- Verify supported locales in `config/app.php`
- Check middleware is registered in `bootstrap/app.php`

**Layout issues?**
- Test both languages
- Check text length (Chinese can be shorter/longer)
- Verify Tailwind classes handle content well

---

**Quick Links:**
- [Laravel i18n Docs](https://laravel.com/docs/localization)
- [Chinese Language Tags](https://www.w3.org/International/questions/qa-html-language-declarations)
- [Hong Kong Locale Code](https://en.wikipedia.org/wiki/IETF_language_tag)
