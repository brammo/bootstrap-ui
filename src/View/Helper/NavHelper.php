<?php
declare(strict_types=1);

namespace Brammo\BootstrapUI\View\Helper;

use Cake\View\Helper;
use Cake\View\StringTemplateTrait;

/**
 * Nav Helper
 *
 * Renders Bootstrap 5 nav tabs, pills, or underline with JavaScript tab-switching behavior.
 * Supports both buttons (in-page panels) and links (navigational tabs).
 *
 * @property \Brammo\BootstrapUI\View\Helper\IconHelper $Icon
 * @property \Cake\View\Helper\UrlHelper $Url
 * @extends \Cake\View\Helper<\Cake\View\View>
 */
class NavHelper extends Helper
{
    use StringTemplateTrait;

    /**
     * List of helpers used by this helper
     *
     * @var array<int|string, string|array<string, mixed>>
     */
    protected array $helpers = [
        'Url',
        'Brammo/BootstrapUI.Icon',
    ];

    /**
     * Default config for the helper.
     *
     * @var array<string, mixed>
     */
    protected array $_defaultConfig = [
        'type' => 'tabs', // 'tabs', 'pills', or 'underline'
        'fade' => true,
        'fill' => false,
        'justified' => false,
        'vertical' => false,
        'templates' => [
            'nav' => '<ul{{attrs}}>{{content}}</ul>',
            'navItem' => '<li{{attrs}}>{{content}}</li>',
            'navButton' => '<button{{attrs}}>{{content}}</button>',
            'navLink' => '<a{{attrs}}>{{content}}</a>',
            'tabContent' => '<div{{attrs}}>{{content}}</div>',
            'tabPane' => '<div{{attrs}}>{{content}}</div>',
        ],
    ];

    /**
     * Default attributes for the templates
     *
     * @var array<string, array<string, string>>
     */
    protected array $_defaultAttributes = [
        'nav' => [
            'class' => 'nav',
            'role' => 'tablist',
        ],
        'navItem' => [
            'class' => 'nav-item',
            'role' => 'presentation',
        ],
        'navButton' => [
            'class' => 'nav-link',
            'type' => 'button',
            'role' => 'tab',
        ],
        'navLink' => [
            'class' => 'nav-link',
        ],
        'tabContent' => [
            'class' => 'tab-content',
        ],
        'tabPane' => [
            'class' => 'tab-pane',
            'role' => 'tabpanel',
            'tabindex' => '0',
        ],
    ];

    /**
     * The tabs collection
     *
     * @var array<int, array<string, mixed>>
     */
    protected array $tabs = [];

    /**
     * The links collection (navigational tabs without panels)
     *
     * @var array<int, array<string, mixed>>
     */
    protected array $links = [];

    /**
     * Add a tab with panel content
     *
     * Options:
     * - `icon`: Icon name to display before the title (uses IconHelper)
     * - `namespace`: Icon set class for this item (for example `fa-solid` or `ti`)
     * - `prefix`: Icon class prefix for this item (for example `fa` or `ti`)
     * - `size`: Icon size token for this item
     * - `active`: Force this tab to be active (default: first tab is active)
     * - `disabled`: Disable this tab
     * - Any other options are used as HTML attributes for the button element
     *
     * @param string $id Unique identifier for the tab (used for panel ID)
     * @param string|null $title Tab title text
     * @param string|null $content Tab panel content
     * @param array<string, mixed> $options Options for the tab
     * @return $this
     */
    public function add(string $id, ?string $title, ?string $content, array $options = [])
    {
        $this->tabs[] = [
            'id' => $id,
            'title' => $title ?? '',
            'content' => $content ?? '',
            'options' => $options,
        ];

        return $this;
    }

    /**
     * Add a navigational link (no panel content)
     *
     * Options:
     * - `icon`: Icon name to display before the title (uses IconHelper)
     * - `namespace`: Icon set class for this item (for example `fa-solid` or `ti`)
     * - `prefix`: Icon class prefix for this item (for example `fa` or `ti`)
     * - `size`: Icon size token for this item
     * - `active`: Mark this link as active
     * - `disabled`: Disable this link
     * - Any other options are used as HTML attributes for the link element
     *
     * @param string|null $title Link title text
     * @param string|array<string, mixed> $url Link URL (string or CakePHP URL array)
     * @param array<string, mixed> $options Options for the tab
     * @return $this
     */
    public function addLink(?string $title, string|array $url, array $options = [])
    {
        $this->links[] = [
            'title' => $title ?? '',
            'url' => $url,
            'options' => $options,
        ];

        return $this;
    }

    /**
     * Render the nav and tab content
     *
     * Options:
     * - `type`: 'tabs', 'pills', or 'underline' (overrides default)
     * - `fade`: Enable fade animation (overrides default)
     * - `fill`: Make nav items fill available width
     * - `justified`: Make nav items equal width
     * - `vertical`: Render nav vertically
     * - `navAttrs`: HTML attributes for the nav element
     * - `contentAttrs`: HTML attributes for the tab-content element
     *
     * @param array<string, mixed> $options Options for rendering
     * @return string
     */
    public function render(array $options = []): string
    {
        /** @var bool $fade */
        $fade = $options['fade'] ?? $this->getConfig('fade');
        /** @var bool $vertical */
        $vertical = $options['vertical'] ?? $this->getConfig('vertical');
        /** @var array<string, mixed> $contentAttrs */
        $contentAttrs = $options['contentAttrs'] ?? [];

        $templater = $this->templater();

        $nav = $templater->format('nav', [
            'attrs' => $templater->formatAttributes($this->navAttributes($options)),
            'content' => $this->renderNavItems(),
        ]);

        // Render tab content (only if we have tabs with content)
        $tabContent = '';
        if (!empty($this->tabs)) {
            $tabContent = $this->renderTabContent($fade, $contentAttrs);
        }

        // Clear collections
        $this->tabs = [];
        $this->links = [];

        // For vertical layout, wrap in a flex container
        if ($vertical && !empty($tabContent)) {
            return '<div class="d-flex align-items-start">' . $nav . $tabContent . '</div>';
        }

        return $nav . $tabContent;
    }

    /**
     * Render only the nav (without tab content)
     *
     * Useful when you want to render just navigational links.
     *
     * @param array<string, mixed> $options Options for rendering
     * @return string
     */
    public function renderNav(array $options = []): string
    {
        $templater = $this->templater();

        $nav = $templater->format('nav', [
            'attrs' => $templater->formatAttributes($this->navAttributes($options)),
            'content' => $this->renderNavItems(),
        ]);

        // Clear collections
        $this->tabs = [];
        $this->links = [];

        return $nav;
    }

    /**
     * Build nav element attributes from render options
     *
     * `role="tablist"` is only added when the nav contains tab buttons.
     *
     * @param array<string, mixed> $options Render options
     * @return array<string, mixed>
     */
    protected function navAttributes(array $options): array
    {
        /** @var string $type */
        $type = $options['type'] ?? $this->getConfig('type');
        /** @var bool $fill */
        $fill = $options['fill'] ?? $this->getConfig('fill');
        /** @var bool $justified */
        $justified = $options['justified'] ?? $this->getConfig('justified');
        /** @var bool $vertical */
        $vertical = $options['vertical'] ?? $this->getConfig('vertical');
        /** @var array<string, mixed> $navAttrs */
        $navAttrs = $options['navAttrs'] ?? [];

        $navClasses = ['nav'];
        $navClasses[] = match ($type) {
            'pills' => 'nav-pills',
            'underline' => 'nav-underline',
            default => 'nav-tabs',
        };

        if ($fill) {
            $navClasses[] = 'nav-fill';
        }
        if ($justified) {
            $navClasses[] = 'nav-justified';
        }
        if ($vertical) {
            $navClasses[] = 'flex-column';
        }

        $attrs = $this->mergeAttributes('nav', $navAttrs);
        $attrs['class'] = $this->joinClasses($navClasses, $navAttrs['class'] ?? null);

        if (empty($this->tabs) && !array_key_exists('role', $navAttrs)) {
            unset($attrs['role']);
        }

        return $attrs;
    }

    /**
     * Render nav items (buttons for tabs, links for navigation)
     *
     * @return string
     */
    protected function renderNavItems(): string
    {
        $templater = $this->templater();
        $items = [];
        $activeTabIndex = $this->getActiveTabIndex();

        // Render tab buttons
        foreach ($this->tabs as $index => $tab) {
            /** @var string $id */
            $id = $tab['id'];
            /** @var string $title */
            $title = $tab['title'];
            /** @var array<string, mixed> $options */
            $options = $tab['options'];

            // Extract special options
            /** @var string|null $icon */
            $icon = $options['icon'] ?? null;
            $iconOptions = $this->iconOptions($options);
            /** @var bool $active */
            $active = $index === $activeTabIndex;
            $disabled = (bool)($options['disabled'] ?? false);
            unset(
                $options['icon'],
                $options['namespace'],
                $options['prefix'],
                $options['size'],
                $options['active'],
                $options['disabled'],
            );

            // Build button attributes
            $buttonAttrs = $this->mergeAttributes('navButton', $options);
            $buttonAttrs['id'] = $id . '-tab';
            $buttonAttrs['data-bs-toggle'] = 'tab';
            $buttonAttrs['data-bs-target'] = '#' . $id;
            $buttonAttrs['aria-controls'] = $id;
            $buttonAttrs['aria-selected'] = $active ? 'true' : 'false';

            // Add active/disabled classes
            $buttonClasses = ['nav-link'];
            if ($active) {
                $buttonClasses[] = 'active';
            }
            if ($disabled) {
                $buttonClasses[] = 'disabled';
                $buttonAttrs['disabled'] = 'disabled';
                $buttonAttrs['tabindex'] = '-1';
                $buttonAttrs['aria-disabled'] = 'true';
            }
            $buttonAttrs['class'] = $this->joinClasses($buttonClasses, $options['class'] ?? null);

            // Build title with icon
            $titleContent = $this->buildTitle($title, $icon, $iconOptions);

            // Render button
            $button = $templater->format('navButton', [
                'attrs' => $templater->formatAttributes($buttonAttrs),
                'content' => $titleContent,
            ]);

            // Render nav item
            $itemAttrs = $this->mergeAttributes('navItem', []);
            $items[] = $templater->format('navItem', [
                'attrs' => $templater->formatAttributes($itemAttrs),
                'content' => $button,
            ]);
        }

        // Render navigational links
        foreach ($this->links as $link) {
            /** @var string $title */
            $title = $link['title'];
            /** @var string|array<string, mixed> $url */
            $url = $link['url'];
            /** @var array<string, mixed> $options */
            $options = $link['options'];

            // Extract special options
            /** @var string|null $icon */
            $icon = $options['icon'] ?? null;
            $iconOptions = $this->iconOptions($options);
            $active = (bool)($options['active'] ?? false);
            $disabled = (bool)($options['disabled'] ?? false);
            unset(
                $options['icon'],
                $options['namespace'],
                $options['prefix'],
                $options['size'],
                $options['active'],
                $options['disabled'],
            );

            // Build link attributes
            $linkAttrs = $this->mergeAttributes('navLink', $options);
            $linkAttrs['href'] = is_array($url) ? $this->Url->build($url) : $url;

            // Add active/disabled classes
            $linkClasses = ['nav-link'];
            if ($active) {
                $linkClasses[] = 'active';
                $linkAttrs['aria-current'] = 'page';
            }
            if ($disabled) {
                $linkClasses[] = 'disabled';
                $linkAttrs['tabindex'] = '-1';
                $linkAttrs['aria-disabled'] = 'true';
            }
            $linkAttrs['class'] = $this->joinClasses($linkClasses, $options['class'] ?? null);

            // Build title with icon
            $titleContent = $this->buildTitle($title, $icon, $iconOptions);

            // Render link
            $linkHtml = $templater->format('navLink', [
                'attrs' => $templater->formatAttributes($linkAttrs),
                'content' => $titleContent,
            ]);

            // Render nav item
            $itemAttrs = $this->mergeAttributes('navItem', []);
            unset($itemAttrs['role']); // No role for link items
            $items[] = $templater->format('navItem', [
                'attrs' => $templater->formatAttributes($itemAttrs),
                'content' => $linkHtml,
            ]);
        }

        return implode("\n", $items);
    }

    /**
     * Render tab content panels
     *
     * @param bool $fade Whether fade is enabled
     * @param array<string, mixed> $contentAttrs Attributes for tab-content wrapper
     * @return string
     */
    protected function renderTabContent(bool $fade, array $contentAttrs = []): string
    {
        $templater = $this->templater();
        $panes = [];
        $activeTabIndex = $this->getActiveTabIndex();

        foreach ($this->tabs as $index => $tab) {
            /** @var string $id */
            $id = $tab['id'];
            /** @var string $content */
            $content = $tab['content'];

            /** @var bool $active */
            $active = $index === $activeTabIndex;

            // Build pane attributes
            $paneAttrs = $this->mergeAttributes('tabPane', []);
            $paneAttrs['id'] = $id;
            $paneAttrs['aria-labelledby'] = $id . '-tab';

            // Build pane classes
            $paneClasses = ['tab-pane'];
            if ($fade) {
                $paneClasses[] = 'fade';
            }
            if ($active) {
                $paneClasses[] = 'show';
                $paneClasses[] = 'active';
            }
            $paneAttrs['class'] = implode(' ', $paneClasses);

            // Render pane
            $panes[] = $templater->format('tabPane', [
                'attrs' => $templater->formatAttributes($paneAttrs),
                'content' => $content,
            ]);
        }

        // Render tab-content wrapper
        $wrapperAttrs = $this->mergeAttributes('tabContent', $contentAttrs);

        return $templater->format('tabContent', [
            'attrs' => $templater->formatAttributes($wrapperAttrs),
            'content' => implode("\n", $panes),
        ]);
    }

    /**
     * Index of the tab that should be active (first explicit active, else first tab)
     *
     * @return int
     */
    protected function getActiveTabIndex(): int
    {
        foreach ($this->tabs as $index => $tab) {
            if ((bool)($tab['options']['active'] ?? false)) {
                return $index;
            }
        }

        return 0;
    }

    /**
     * Icon options for one tab or link.
     *
     * @param array<string, mixed> $options Tab or link options.
     * @return array<string, mixed>
     */
    protected function iconOptions(array $options): array
    {
        $iconOptions = [];
        foreach (['namespace', 'prefix', 'size'] as $key) {
            if (array_key_exists($key, $options)) {
                $iconOptions[$key] = $options[$key];
            }
        }

        return $iconOptions;
    }

    /**
     * Join structural classes with an optional user class
     *
     * @param array<int, string> $classes Structural classes
     * @param mixed $extraClass User-provided class
     * @return string
     */
    protected function joinClasses(array $classes, mixed $extraClass): string
    {
        if (is_string($extraClass) && trim($extraClass) !== '') {
            $classes[] = trim($extraClass);
        }

        return implode(' ', $classes);
    }

    /**
     * Build title with optional icon
     *
     * @param string $title The title text
     * @param string|null $icon Optional icon name
     * @param array<string, mixed> $iconOptions Namespace, prefix, and size for this icon
     * @return string
     */
    protected function buildTitle(string $title, ?string $icon, array $iconOptions = []): string
    {
        if ($icon === null) {
            return $title;
        }

        return $this->Icon->icon($icon, $iconOptions) . ' ' . $title;
    }

    /**
     * Merge default attributes with provided attributes
     *
     * @param string $template The template name
     * @param array<string, mixed> $attrs The attributes to merge
     * @return array<string, mixed>
     */
    protected function mergeAttributes(string $template, array $attrs): array
    {
        $defaults = $this->_defaultAttributes[$template] ?? [];

        return $attrs + $defaults;
    }
}
