# Implementation Example: Using Translations in Pages

This document shows concrete examples of how to integrate translations into your existing pages.

## Example 1: Home Page (pages/home.blade.php)

### Before (Static Text)
```blade
<p class="text-lg text-gray-400 mb-2">
    Hi, I'm
</p>

<h1 class="text-5xl sm:text-6xl font-bold text-white mb-4">
    Charlie Tam
</h1>

<p class="text-xl text-blue-400 font-medium mb-6">
    💻 Computer Science Student at HKUST
</p>
```

### After (With Translations)
```blade
<p class="text-lg text-gray-400 mb-2">
    {{ __('messages.home.greeting') }}
</p>

<h1 class="text-5xl sm:text-6xl font-bold text-white mb-4">
    Charlie Tam
</h1>

<p class="text-xl text-blue-400 font-medium mb-6">
    {{ __('messages.home.role') }}
</p>
```

### Add to Translation Files

**resources/lang/en/messages.php:**
```php
'home' => [
    'greeting' => 'Hi, I\'m',
    'role' => '💻 Computer Science Student at HKUST',
    'cta_button' => 'View My Work',
],
```

**resources/lang/zh-HK/messages.php:**
```php
'home' => [
    'greeting' => '你好，我是',
    'role' => '💻 香港科技大學計算機科學學生',
    'cta_button' => '查看我的作品',
],
```

---

## Example 2: Contact Form (pages/contact.blade.php)

### Before (Static HTML)
```blade
<form method="POST" action="{{ route('contact.store') }}">
    @csrf
    <input 
        type="text" 
        name="name" 
        placeholder="Your Name"
        required
    >
    <input 
        type="email" 
        name="email" 
        placeholder="Your Email"
        required
    >
    <textarea 
        name="message" 
        placeholder="Your Message"
        required
    ></textarea>
    <button type="submit">Send Message</button>
</form>
```

### After (With Translations)
```blade
<form method="POST" action="{{ route('contact.store') }}">
    @csrf
    <input 
        type="text" 
        name="name" 
        placeholder="{{ __('messages.contact.name_placeholder') }}"
        required
    >
    <input 
        type="email" 
        name="email" 
        placeholder="{{ __('messages.contact.email_placeholder') }}"
        required
    >
    <textarea 
        name="message" 
        placeholder="{{ __('messages.contact.message_placeholder') }}"
        required
    ></textarea>
    <button type="submit">{{ __('messages.contact.send') }}</button>
</form>
```

### Add to Translation Files

**resources/lang/en/messages.php:**
```php
'contact' => [
    'name_placeholder' => 'Your Name',
    'email_placeholder' => 'Your Email',
    'message_placeholder' => 'Your Message',
    'send' => 'Send Message',
],
```

**resources/lang/zh-HK/messages.php:**
```php
'contact' => [
    'name_placeholder' => '你的名字',
    'email_placeholder' => '你的電郵',
    'message_placeholder' => '你的訊息',
    'send' => '發送訊息',
],
```

---

## Example 3: Navigation Bar (Updated in navbar.blade.php)

Already implemented! The navbar now includes:

```blade
@php
    $currentLocale = app()->getLocale();
@endphp
<a href="{{ request()->fullUrlWithQuery(['lang' => 'en']) }}"
   class="px-2 py-1 rounded text-xs transition-colors
          {{ $currentLocale === 'en' 
              ? 'bg-blue-600 text-white' 
              : 'text-gray-300 hover:text-white' }}">
    EN
</a>
<a href="{{ request()->fullUrlWithQuery(['lang' => 'zh-HK']) }}"
   class="px-2 py-1 rounded text-xs transition-colors
          {{ $currentLocale === 'zh-HK' 
              ? 'bg-blue-600 text-white' 
              : 'text-gray-300 hover:text-white' }}">
    繁
</a>
```

---

## Example 4: Projects Page (Dynamic Content)

For database-driven content like projects, add translations to the database:

### Model Example

```php
// app/Models/Project.php
class Project extends Model
{
    protected $fillable = ['name', 'description', 'en_name', 'zh_name', 'en_description', 'zh_description'];
    
    public function getLocalizedName()
    {
        $locale = app()->getLocale();
        if ($locale === 'zh-HK' && $this->zh_name) {
            return $this->zh_name;
        }
        return $this->en_name ?? $this->name;
    }
    
    public function getLocalizedDescription()
    {
        $locale = app()->getLocale();
        if ($locale === 'zh-HK' && $this->zh_description) {
            return $this->zh_description;
        }
        return $this->en_description ?? $this->description;
    }
}
```

### View Usage

```blade
@foreach ($projects as $project)
    <h3>{{ $project->getLocalizedName() }}</h3>
    <p>{{ $project->getLocalizedDescription() }}</p>
@endforeach
```

---

## Example 5: Admin Panel Translations

### Before
```blade
<h1>Dashboard</h1>
<nav>
    <a href="{{ route('admin.projects.index') }}">Projects</a>
    <a href="{{ route('admin.skills.index') }}">Skills</a>
    <a href="{{ route('admin.messages.index') }}">Messages</a>
</nav>
```

### After
```blade
<h1>{{ __('messages.admin.dashboard') }}</h1>
<nav>
    <a href="{{ route('admin.projects.index') }}">{{ __('messages.admin.projects') }}</a>
    <a href="{{ route('admin.skills.index') }}">{{ __('messages.admin.skills') }}</a>
    <a href="{{ route('admin.messages.index') }}">{{ __('messages.admin.messages') }}</a>
</nav>
```

---

## Step-by-Step Implementation Checklist

For each page you want to localize:

- [ ] Identify all user-facing text
- [ ] Add English translation keys to `resources/lang/en/messages.php`
- [ ] Add Chinese translations to `resources/lang/zh-HK/messages.php`
- [ ] Replace hardcoded text with `{{ __('messages.key') }}`
- [ ] Test both languages
- [ ] Review translations with native speakers
- [ ] Deploy and monitor for any issues

---

## Testing Your Translations

### URL-based Testing
```
http://localhost:8000/?lang=en      # View in English
http://localhost:8000/?lang=zh-HK   # View in Chinese
```

### Blade Testing in Controllers
```php
// Switch language for testing
app()->setLocale('zh-HK');
$text = __('messages.nav.home'); // Returns '首頁'
```

### PHP Testing
```php
// Test in tinker
php artisan tinker
>>> app()->setLocale('zh-HK')
>>> __('messages.nav.home')
=> '首頁'
```

---

## Tips for Quality Translations

1. **Hong Kong Chinese Specifics**:
   - Use Traditional Chinese characters (not Simplified)
   - Use Hong Kong-specific terminology
   - Be aware of cultural nuances

2. **Consistency**:
   - Use the same term for the same concept throughout
   - Maintain consistent style (formal/informal)

3. **Testing**:
   - Test all UI elements in both languages
   - Check for text overflow/layout issues
   - Verify right-to-left text handling if needed

4. **Performance**:
   - Translation calls are cached in production
   - No performance penalty after initial load

---

## Next Steps

1. Start with critical pages (home, contact, projects)
2. Have translations reviewed by native speakers
3. Gradually translate remaining pages
4. Consider adding more languages (Simplified Chinese, Japanese, etc.)
5. Implement language-specific URLs (/en/, /zh-HK/)

