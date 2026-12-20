(() => {
    const families = [
        ['Ocean', [
            ['Ocean teal', '#176f86'], ['Deep sea', '#155e75'], ['Turquoise', '#0891b2'], ['Cyan', '#06b6d4'],
            ['Lagoon', '#0e7490'], ['Marine', '#0369a1'], ['Sky', '#0284c7'], ['Arctic', '#38bdf8']
        ]],
        ['Blue', [
            ['Royal blue', '#2563eb'], ['Cobalt', '#1d4ed8'], ['Sapphire', '#1e40af'], ['Azure', '#3b82f6'],
            ['Midnight blue', '#3730a3'], ['Indigo', '#4f46e5'], ['Periwinkle', '#6366f1'], ['Cornflower', '#6593f5']
        ]],
        ['Violet', [
            ['Violet', '#7c3aed'], ['Amethyst', '#8b5cf6'], ['Lavender', '#a78bfa'], ['Grape', '#6d28d9'],
            ['Plum', '#9333ea'], ['Orchid', '#a855f7'], ['Mulberry', '#86198f'], ['Iris', '#5850ec']
        ]],
        ['Rose', [
            ['Magenta', '#c026d3'], ['Fuchsia', '#d946ef'], ['Pink', '#db2777'], ['Rose', '#e11d48'],
            ['Raspberry', '#be185d'], ['Crimson', '#be123c'], ['Blush', '#f472b6'], ['Coral rose', '#fb7185']
        ]],
        ['Ember', [
            ['Crimson red', '#b91c1c'], ['Scarlet', '#dc2626'], ['Tomato', '#ef4444'], ['Burnt orange', '#c2410c'],
            ['Tangerine', '#ea580c'], ['Orange', '#f97316'], ['Terracotta', '#b45336'], ['Copper', '#a16236']
        ]],
        ['Sunlight', [
            ['Amber', '#d97706'], ['Saffron', '#f59e0b'], ['Gold', '#ca8a04'], ['Honey', '#a16207'],
            ['Ochre', '#b45309'], ['Mustard', '#a3a324'], ['Olive', '#727a24'], ['Lime', '#65a30d']
        ]],
        ['Forest', [
            ['Forest', '#166534'], ['Emerald', '#059669'], ['Jade', '#047857'], ['Mint', '#10b981'],
            ['Green', '#16a34a'], ['Fern', '#15803d'], ['Sea green', '#0d9488'], ['Pine', '#0f766e']
        ]],
        ['Studio', [
            ['Slate', '#475569'], ['Graphite', '#374151'], ['Charcoal', '#334155'], ['Steel', '#526b80'],
            ['Stone', '#78716c'], ['Taupe', '#8b6f62'], ['Dusty blue', '#537b9c'], ['Sage', '#5f8b75']
        ]]
    ];

    const palette = families.flatMap(([family, colors]) => colors.map(([name, color]) => ({
        id: name.toLowerCase().replace(/[^a-z0-9]+/g, '-'),
        name, color, family
    })));

    // All advanced choices are allowlisted; no user-provided CSS is ever rendered.
    // Keep crm-appearance-options.css synchronized with buildAdvancedCss().
    const advancedGroups = [
        { name: "Color & surfaces", settings: [
            {"id":"canvas-tint","label":"Workspace canvas","selector":"&","property":"--studio-canvas","desktop":false,"options":[{"id":"accent-tint","label":"Accent tint","value":"color-mix(in srgb, var(--studio-surface) 92%, var(--crm-primary) 8%)"},{"id":"neutral","label":"Neutral","value":"color-mix(in srgb, var(--studio-surface) 94%, var(--studio-ink) 6%)"}]},
            {"id":"surface-tint","label":"Card surface","selector":"&","property":"--studio-surface","desktop":false,"options":[{"id":"soft-tint","label":"Soft tint","value":"color-mix(in srgb, Canvas 95%, var(--crm-primary) 5%)"},{"id":"neutral","label":"Neutral","value":"Canvas"}]},
            {"id":"border-tone","label":"Border contrast","selector":"&","property":"--studio-line","desktop":false,"options":[{"id":"gentle","label":"Gentle","value":"color-mix(in srgb, var(--studio-surface) 91%, var(--studio-ink) 9%)"},{"id":"defined","label":"Defined","value":"color-mix(in srgb, var(--studio-surface) 72%, var(--studio-ink) 28%)"}]},
            {"id":"secondary-ink","label":"Secondary text contrast","selector":"&","property":"--studio-secondary","desktop":false,"options":[{"id":"stronger","label":"Stronger","value":"var(--studio-ink)"},{"id":"medium","label":"Medium","value":"color-mix(in srgb, var(--studio-ink) 83%, var(--studio-surface) 17%)"}]},
            {"id":"nav-tint","label":"Navigation surface","selector":"&","property":"--studio-nav","desktop":false,"options":[{"id":"match-cards","label":"Match cards","value":"var(--studio-surface)"},{"id":"accent-wash","label":"Accent wash","value":"color-mix(in srgb, var(--studio-surface) 91%, var(--crm-primary) 9%)"}]},
            {"id":"nav-hover","label":"Navigation hover color","selector":"&","property":"--studio-nav-hover","desktop":false,"options":[{"id":"accent","label":"Accent","value":"var(--crm-primary-soft)"},{"id":"neutral","label":"Neutral","value":"color-mix(in srgb, var(--studio-surface) 88%, var(--studio-ink) 12%)"}]},
            {"id":"table-hover","label":"Table hover color","selector":"&","property":"--studio-table-hover","desktop":false,"options":[{"id":"accent","label":"Accent","value":"var(--crm-primary-soft)"},{"id":"subtle","label":"Subtle","value":"color-mix(in srgb, var(--studio-surface) 94%, var(--studio-ink) 6%)"}]},
            {"id":"page-link-style","label":"Text link style","selector":"& .ws-content .crm-text-link","property":"text-decoration","desktop":false,"options":[{"id":"underlined","label":"Underlined","value":"underline"},{"id":"plain","label":"Plain","value":"none"}]},
            {"id":"selection-tone","label":"Checkbox accent","selector":"& .ws-content input:is([type=checkbox],[type=radio])","property":"accent-color","desktop":false,"options":[{"id":"brand","label":"Brand","value":"var(--crm-preset-button)"},{"id":"neutral","label":"Neutral","value":"var(--studio-secondary)"}]},
            {"id":"canvas-pattern","label":"Workspace background detail","selector":"& .ws-main","property":"background-image","desktop":false,"options":[{"id":"dots","label":"Dots","value":"radial-gradient(var(--studio-line) 0.7px, transparent 0.7px)"},{"id":"none","label":"None","value":"none"}],"extra":{"dots":"background-size:16px 16px"}}
        ] },
        { name: "Typography", settings: [
            {"id":"font-family","label":"Workspace font","selector":"&","property":"font-family","desktop":false,"options":[{"id":"system","label":"System","value":"system-ui, sans-serif"},{"id":"classic","label":"Classic","value":"Arial, Helvetica, sans-serif"},{"id":"humanist","label":"Humanist","value":"Trebuchet MS, system-ui, sans-serif"}]},
            {"id":"base-size","label":"Workspace text size","selector":"&","property":"font-size","desktop":false,"options":[{"id":"small","label":"Small","value":"12px"},{"id":"medium","label":"Medium","value":"14px"},{"id":"large","label":"Large","value":"15px"}]},
            {"id":"base-line","label":"Workspace line spacing","selector":"&","property":"line-height","desktop":false,"options":[{"id":"compact","label":"Compact","value":"1.35"},{"id":"relaxed","label":"Relaxed","value":"1.65"}]},
            {"id":"heading-size","label":"Page heading text size","selector":"& :is(.crm-page-heading h1,.crm-data-heading h1,.pm-heading h1,.ws-heading)","property":"font-size","desktop":false,"options":[{"id":"small","label":"Small","value":"21px"},{"id":"large","label":"Large","value":"28px"},{"id":"extra-large","label":"Extra large","value":"31px"}]},
            {"id":"heading-weight","label":"Page heading weight","selector":"& :is(.crm-page-heading h1,.crm-data-heading h1,.pm-heading h1,.ws-heading)","property":"font-weight","desktop":false,"options":[{"id":"medium","label":"Medium","value":"550"},{"id":"bold","label":"Bold","value":"750"},{"id":"heavy","label":"Heavy","value":"800"}]},
            {"id":"heading-spacing","label":"Heading letter spacing","selector":"& :is(.crm-page-heading h1,.crm-data-heading h1,.pm-heading h1,.ws-heading)","property":"letter-spacing","desktop":false,"options":[{"id":"natural","label":"Natural","value":"normal"},{"id":"tight","label":"Tight","value":"-0.025em"},{"id":"wide","label":"Wide","value":"0.015em"}]},
            {"id":"section-title-size","label":"Section title size","selector":"& :is(.crm-studio-board-heading h2,.crm-card-heading h2)","property":"font-size","desktop":false,"options":[{"id":"medium","label":"Medium","value":"14px"},{"id":"large","label":"Large","value":"16px"}]},
            {"id":"section-title-weight","label":"Section title weight","selector":"& :is(.crm-studio-board-heading h2,.crm-card-heading h2)","property":"font-weight","desktop":false,"options":[{"id":"medium","label":"Medium","value":"550"},{"id":"bold","label":"Bold","value":"750"}]},
            {"id":"section-title-case","label":"Section title style","selector":"& :is(.crm-studio-board-heading h2,.crm-card-heading h2)","property":"text-transform","desktop":false,"options":[{"id":"sentence","label":"Sentence","value":"none"},{"id":"uppercase","label":"Uppercase","value":"uppercase"}]},
            {"id":"numbers","label":"Numeric alignment font","selector":"& :is(.crm-metric strong,.crm-finance-value strong,.crm-data-table td[data-studio-number])","property":"font-variant-numeric","desktop":false,"options":[{"id":"proportional","label":"Proportional","value":"proportional-nums"},{"id":"tabular","label":"Tabular","value":"tabular-nums"}]}
        ] },
        { name: "Layout & spacing", settings: [
            {"id":"workspace-width","label":"Workspace maximum width (desktop)","selector":"& .ws-content","property":"max-width","desktop":true,"options":[{"id":"narrow","label":"Narrow","value":"1200px"},{"id":"wide","label":"Wide","value":"1600px"},{"id":"full","label":"Full","value":"none"}]},
            {"id":"workspace-padding-x","label":"Page side padding (desktop)","selector":"& .ws-content","property":"padding-inline","desktop":true,"options":[{"id":"compact","label":"Compact","value":"16px"},{"id":"spacious","label":"Spacious","value":"32px"},{"id":"wide","label":"Wide","value":"40px"}]},
            {"id":"workspace-padding-y","label":"Page top padding","selector":"& .ws-content","property":"padding-top","desktop":false,"options":[{"id":"compact","label":"Compact","value":"10px"},{"id":"spacious","label":"Spacious","value":"28px"}]},
            {"id":"workspace-bottom","label":"Page bottom padding","selector":"& .ws-content","property":"padding-bottom","desktop":false,"options":[{"id":"compact","label":"Compact","value":"20px"},{"id":"spacious","label":"Spacious","value":"48px"}]},
            {"id":"page-heading-gap","label":"Heading bottom spacing","selector":"& :is(.crm-page-heading,.crm-data-heading)","property":"margin-bottom","desktop":false,"options":[{"id":"tight","label":"Tight","value":"8px"},{"id":"airy","label":"Airy","value":"24px"}]},
            {"id":"page-heading-height","label":"Page heading height","selector":"& :is(.crm-page-heading,.crm-data-heading)","property":"min-height","desktop":false,"options":[{"id":"compact","label":"Compact","value":"30px"},{"id":"spacious","label":"Spacious","value":"48px"}]},
            {"id":"dashboard-gap","label":"Dashboard section spacing","selector":"& .crm-studio-dashboard","property":"gap","desktop":false,"options":[{"id":"tight","label":"Tight","value":"9px"},{"id":"airy","label":"Airy","value":"24px"}]},
            {"id":"widget-gap","label":"Workspace card grid spacing","selector":"& .ws-grid","property":"gap","desktop":false,"options":[{"id":"tight","label":"Tight","value":"8px"},{"id":"airy","label":"Airy","value":"24px"}]},
            {"id":"insight-columns","label":"Insights arrangement (desktop)","selector":"& .crm-studio-insight-grid:not(:has(> [hidden]))","property":"grid-template-columns","desktop":true,"options":[{"id":"equal","label":"Equal","value":"minmax(0,1fr) minmax(0,1fr)"}]},
            {"id":"invoice-columns","label":"Invoice board layout (desktop)","selector":"& .crm-studio-invoice-grid","property":"grid-template-columns","desktop":true,"options":[{"id":"equal","label":"Equal","value":"minmax(0,1fr) minmax(0,1fr)"}]}
        ] },
        { name: "Sidebar & navigation", settings: [
            {"id":"sidebar-width","label":"Sidebar width (desktop)","selector":"&","property":"--crm-sidebar-width","desktop":true,"options":[{"id":"compact","label":"Compact","value":"210px"},{"id":"wide","label":"Wide","value":"264px"},{"id":"extra-wide","label":"Extra wide","value":"288px"}]},
            {"id":"sidebar-rail","label":"Collapsed sidebar width (desktop)","selector":"&","property":"--studio-rail","desktop":true,"options":[{"id":"small","label":"Small","value":"60px"},{"id":"wide","label":"Wide","value":"76px"}]},
            {"id":"sidebar-border","label":"Sidebar divider","selector":"& .ws-sidebar","property":"border-right-width","desktop":false,"options":[{"id":"none","label":"None","value":"0px"},{"id":"strong","label":"Strong","value":"2px"}]},
            {"id":"brand-height","label":"Brand area height","selector":"& .crm-studio-brand","property":"height","desktop":false,"options":[{"id":"compact","label":"Compact","value":"56px"},{"id":"tall","label":"Tall","value":"76px"}]},
            {"id":"brand-mark-radius","label":"Brand icon corners","selector":"& .crm-studio-brand-mark","property":"border-radius","desktop":false,"options":[{"id":"square","label":"Square","value":"3px"},{"id":"round","label":"Round","value":"50%"}]},
            {"id":"brand-title","label":"Brand name size","selector":"& .crm-studio-brand-copy strong","property":"font-size","desktop":false,"options":[{"id":"small","label":"Small","value":"14px"},{"id":"large","label":"Large","value":"18px"}]},
            {"id":"brand-subtitle","label":"Workspace role text size","selector":"& .crm-studio-brand-copy small","property":"font-size","desktop":false,"options":[{"id":"small","label":"Small","value":"9px"},{"id":"large","label":"Large","value":"12px"}]},
            {"id":"nav-inset","label":"Navigation side inset","selector":"& .crm-sidebar-navigation","property":"padding-inline","desktop":false,"options":[{"id":"tight","label":"Tight","value":"5px"},{"id":"wide","label":"Wide","value":"13px"}]},
            {"id":"nav-gap","label":"Navigation item spacing","selector":"& .crm-compact-nav","property":"gap","desktop":false,"options":[{"id":"tight","label":"Tight","value":"1px"},{"id":"airy","label":"Airy","value":"5px"}]},
            {"id":"nav-row-height","label":"Navigation item height","selector":"& .crm-compact-nav :is(summary,.crm-nav-direct a)","property":"min-height","desktop":false,"options":[{"id":"compact","label":"Compact","value":"32px"},{"id":"tall","label":"Tall","value":"44px"}]},
            {"id":"nav-radius","label":"Navigation item corners","selector":"& .crm-compact-nav :is(summary,.crm-nav-direct a)","property":"border-radius","desktop":false,"options":[{"id":"square","label":"Square","value":"2px"},{"id":"pill","label":"Pill","value":"18px"}]},
            {"id":"nav-label-size","label":"Navigation label size","selector":"& .crm-compact-nav :is(summary,.crm-nav-direct a)","property":"font-size","desktop":false,"options":[{"id":"small","label":"Small","value":"12px"},{"id":"large","label":"Large","value":"14px"}]},
            {"id":"nav-weight","label":"Navigation text weight","selector":"& .crm-compact-nav :is(summary,.crm-nav-direct a)","property":"font-weight","desktop":false,"options":[{"id":"regular","label":"Regular","value":"450"},{"id":"bold","label":"Bold","value":"650"}]},
            {"id":"nav-icon-size","label":"Navigation icon size","selector":"& .crm-compact-nav :is(summary,.crm-nav-direct a) > .bi:first-child","property":"font-size","desktop":false,"options":[{"id":"small","label":"Small","value":"13px"},{"id":"large","label":"Large","value":"18px"}]},
            {"id":"submenu-font","label":"Submenu text size","selector":"& .crm-nav-children a","property":"font-size","desktop":false,"options":[{"id":"small","label":"Small","value":"11px"},{"id":"large","label":"Large","value":"13px"}]},
            {"id":"submenu-space","label":"Submenu item spacing","selector":"& .crm-nav-children a","property":"padding-block","desktop":false,"options":[{"id":"tight","label":"Tight","value":"4px"},{"id":"airy","label":"Airy","value":"10px"}]},
            {"id":"submenu-guide","label":"Submenu guide line","selector":"& .crm-nav-children","property":"border-left-width","desktop":false,"options":[{"id":"none","label":"None","value":"0px"},{"id":"defined","label":"Defined","value":"2px"}]},
            {"id":"nav-active-marker","label":"Active item marker shape","selector":"& :is(.crm-nav-direct a[aria-current],.crm-nav-disclosure.is-current > summary)::before","property":"border-radius","desktop":false,"options":[{"id":"square","label":"Square","value":"0"},{"id":"round","label":"Round","value":"999px"}]},
            {"id":"nav-section-style","label":"Navigation section headings","selector":"& .crm-nav-separator","property":"text-transform","desktop":false,"options":[{"id":"natural","label":"Natural","value":"none"},{"id":"uppercase","label":"Uppercase","value":"uppercase"}]},
            {"id":"nav-search-radius","label":"Navigation search corners","selector":"& .crm-nav-search input","property":"border-radius","desktop":false,"options":[{"id":"square","label":"Square","value":"3px"},{"id":"pill","label":"Pill","value":"18px"}]}
        ] },
        { name: "Topbar & menus", settings: [
            {"id":"header-height","label":"Topbar height (desktop)","selector":"&","property":"--crm-header-height","desktop":true,"options":[{"id":"compact","label":"Compact","value":"50px"},{"id":"tall","label":"Tall","value":"64px"}]},
            {"id":"header-shadow","label":"Topbar shadow","selector":"& .crm-topbar","property":"box-shadow","desktop":false,"options":[{"id":"soft","label":"Soft","value":"0 3px 10px #00000012"},{"id":"raised","label":"Raised","value":"0 4px 14px #00000022"}]},
            {"id":"header-inset","label":"Topbar side padding (desktop)","selector":"& .crm-topbar","property":"padding-inline","desktop":true,"options":[{"id":"compact","label":"Compact","value":"8px"},{"id":"spacious","label":"Spacious","value":"20px"}]},
            {"id":"header-actions-gap","label":"Topbar control spacing (desktop)","selector":"& .crm-top-actions","property":"gap","desktop":true,"options":[{"id":"tight","label":"Tight","value":"4px"},{"id":"wide","label":"Wide","value":"12px"}]},
            {"id":"breadcrumb-size","label":"Breadcrumb text size","selector":"& .crm-breadcrumb","property":"font-size","desktop":false,"options":[{"id":"small","label":"Small","value":"12px"},{"id":"large","label":"Large","value":"15px"}]},
            {"id":"breadcrumb-weight","label":"Breadcrumb weight","selector":"& .crm-breadcrumb","property":"font-weight","desktop":false,"options":[{"id":"regular","label":"Regular","value":"450"},{"id":"bold","label":"Bold","value":"750"}]},
            {"id":"top-icon-radius","label":"Topbar icon corners","selector":"& .crm-topbar .crm-top-icon","property":"border-radius","desktop":false,"options":[{"id":"square","label":"Square","value":"3px"},{"id":"round","label":"Round","value":"50%"}]},
            {"id":"top-icon-size","label":"Topbar icon size","selector":"& .crm-topbar .crm-top-icon > .bi","property":"font-size","desktop":false,"options":[{"id":"small","label":"Small","value":"14px"},{"id":"large","label":"Large","value":"18px"}]},
            {"id":"quick-create-radius","label":"Create button corners","selector":"& .crm-quick-create","property":"border-radius","desktop":false,"options":[{"id":"square","label":"Square","value":"3px"},{"id":"pill","label":"Pill","value":"18px"}]},
            {"id":"profile-avatar-radius","label":"Profile avatar shape","selector":"& .crm-avatar","property":"border-radius","desktop":false,"options":[{"id":"rounded-square","label":"Rounded square","value":"7px"},{"id":"circle","label":"Circle","value":"50%"}]},
            {"id":"menu-radius","label":"Topbar menu corners","selector":"& .crm-top-dropdown","property":"border-radius","desktop":false,"options":[{"id":"square","label":"Square","value":"4px"},{"id":"soft","label":"Soft","value":"14px"}]},
            {"id":"menu-shadow","label":"Topbar menu shadow","selector":"& .crm-top-dropdown","property":"box-shadow","desktop":false,"options":[{"id":"soft","label":"Soft","value":"0 4px 16px #00000018"},{"id":"deep","label":"Deep","value":"0 10px 30px #00000030"}]}
        ] },
        { name: "Cards & boards", settings: [
            {"id":"board-radius","label":"Dashboard board corners","selector":"& .crm-studio-board","property":"border-radius","desktop":false,"options":[{"id":"square","label":"Square","value":"3px"},{"id":"round","label":"Round","value":"16px"}]},
            {"id":"board-border","label":"Dashboard board outline","selector":"& .crm-studio-board","property":"border-width","desktop":false,"options":[{"id":"thin","label":"Thin","value":"1px"},{"id":"strong","label":"Strong","value":"2px"}]},
            {"id":"board-shadow","label":"Dashboard board shadow","selector":"& .crm-studio-board","property":"box-shadow","desktop":false,"options":[{"id":"soft","label":"Soft","value":"0 3px 12px #00000013"},{"id":"raised","label":"Raised","value":"0 7px 22px #00000020"}]},
            {"id":"board-header-height","label":"Board header height","selector":"& .crm-studio-board-heading","property":"min-height","desktop":false,"options":[{"id":"compact","label":"Compact","value":"38px"},{"id":"tall","label":"Tall","value":"54px"}]},
            {"id":"board-header-padding","label":"Board header side padding","selector":"& .crm-studio-board-heading","property":"padding-inline","desktop":false,"options":[{"id":"tight","label":"Tight","value":"10px"},{"id":"wide","label":"Wide","value":"21px"}]},
            {"id":"board-header-bg","label":"Board heading surface","selector":"& .crm-studio-board-heading","property":"background-color","desktop":false,"options":[{"id":"canvas","label":"Canvas","value":"var(--studio-canvas)"},{"id":"accent","label":"Accent","value":"var(--crm-primary-soft)"}]},
            {"id":"board-section-padding","label":"Board section side padding","selector":"& .crm-studio-board :is(.crm-section,.ws-card)","property":"padding-inline","desktop":false,"options":[{"id":"compact","label":"Compact","value":"9px"},{"id":"wide","label":"Wide","value":"21px"}]},
            {"id":"board-section-vertical","label":"Board section vertical padding","selector":"& .crm-studio-board :is(.crm-section,.ws-card)","property":"padding-block","desktop":false,"options":[{"id":"compact","label":"Compact","value":"8px"},{"id":"spacious","label":"Spacious","value":"20px"}]},
            {"id":"card-radius","label":"Workspace card corners","selector":"& .ws-content :is(.ws-card,.pm-card,.glass-card,.card):not(.crm-metric)","property":"border-radius","desktop":false,"options":[{"id":"square","label":"Square","value":"3px"},{"id":"round","label":"Round","value":"16px"}]},
            {"id":"card-shadow","label":"Workspace card shadow","selector":"& .ws-content :is(.ws-card,.pm-card,.glass-card,.card):not(.crm-metric):not(.crm-studio-board *)","property":"box-shadow","desktop":false,"options":[{"id":"soft","label":"Soft","value":"0 3px 12px #00000012"},{"id":"raised","label":"Raised","value":"0 6px 20px #0000001e"}]},
            {"id":"tab-gap","label":"Board tab spacing","selector":"& .crm-studio-tabs","property":"gap","desktop":false,"options":[{"id":"tight","label":"Tight","value":"8px"},{"id":"wide","label":"Wide","value":"24px"}]},
            {"id":"tab-size","label":"Board tab text size","selector":"& .crm-studio-tabs button","property":"font-size","desktop":false,"options":[{"id":"small","label":"Small","value":"11px"},{"id":"large","label":"Large","value":"14px"}]},
            {"id":"tab-indicator","label":"Active tab indicator thickness","selector":"& .crm-studio-tabs button","property":"border-bottom-width","desktop":false,"options":[{"id":"thin","label":"Thin","value":"1px"},{"id":"strong","label":"Strong","value":"3px"}]},
            {"id":"tab-count-radius","label":"Tab counter shape","selector":"& .crm-studio-tab-count","property":"border-radius","desktop":false,"options":[{"id":"square","label":"Square","value":"2px"},{"id":"pill","label":"Pill","value":"999px"}]}
        ] },
        { name: "Metrics & finance", settings: [
            {"id":"metric-value-size","label":"KPI value size","selector":"& .crm-metrics .crm-metric strong","property":"font-size","desktop":false,"options":[{"id":"small","label":"Small","value":"21px"},{"id":"large","label":"Large","value":"30px"}]},
            {"id":"metric-value-weight","label":"KPI value weight","selector":"& .crm-metrics .crm-metric strong","property":"font-weight","desktop":false,"options":[{"id":"medium","label":"Medium","value":"550"},{"id":"heavy","label":"Heavy","value":"800"}]},
            {"id":"metric-label-size","label":"KPI label size","selector":"& .crm-metric-label","property":"font-size","desktop":false,"options":[{"id":"small","label":"Small","value":"10px"},{"id":"large","label":"Large","value":"13px"}]},
            {"id":"metric-icon-radius","label":"KPI icon corners","selector":"& .crm-metric-icon","property":"border-radius","desktop":false,"options":[{"id":"square","label":"Square","value":"3px"},{"id":"circle","label":"Circle","value":"50%"}]},
            {"id":"metric-icon-size","label":"KPI icon glyph size","selector":"& .crm-metric-icon","property":"font-size","desktop":false,"options":[{"id":"small","label":"Small","value":"13px"},{"id":"large","label":"Large","value":"19px"}]},
            {"id":"metric-border","label":"KPI divider width","selector":"& .crm-metrics > .crm-metric","property":"border-right-width","desktop":true,"options":[{"id":"none","label":"None","value":"0px"},{"id":"strong","label":"Strong","value":"2px"}]},
            {"id":"metric-min-height","label":"KPI minimum height","selector":"& .crm-metrics > .crm-metric","property":"min-height","desktop":false,"options":[{"id":"compact","label":"Compact","value":"64px"},{"id":"tall","label":"Tall","value":"101px"}]},
            {"id":"metric-padding","label":"KPI vertical padding","selector":"& .crm-metrics > .crm-metric","property":"padding-block","desktop":false,"options":[{"id":"tight","label":"Tight","value":"4px"},{"id":"airy","label":"Airy","value":"12px"}]},
            {"id":"metric-track","label":"KPI progress thickness","selector":"& .crm-metric-track","property":"height","desktop":false,"options":[{"id":"thin","label":"Thin","value":"1px"},{"id":"thick","label":"Thick","value":"5px"}]},
            {"id":"finance-value-size","label":"Finance value size","selector":"& .crm-finance-value:not(.crm-finance-featured) strong","property":"font-size","desktop":false,"options":[{"id":"small","label":"Small","value":"13px"},{"id":"large","label":"Large","value":"18px"}]},
            {"id":"finance-label-size","label":"Finance label size","selector":"& .crm-finance-value span","property":"font-size","desktop":false,"options":[{"id":"small","label":"Small","value":"10px"},{"id":"large","label":"Large","value":"12px"}]},
            {"id":"finance-gap","label":"Finance value spacing","selector":"& .crm-finance-values","property":"gap","desktop":false,"options":[{"id":"tight","label":"Tight","value":"8px"},{"id":"wide","label":"Wide","value":"20px"}]}
        ] },
        { name: "Charts & progress", settings: [
            {"id":"chart-height","label":"Chart height","selector":"&","property":"--studio-chart-height","desktop":false,"options":[{"id":"short","label":"Short","value":"130px"},{"id":"tall","label":"Tall","value":"210px"},{"id":"extra-tall","label":"Extra tall","value":"250px"}]},
            {"id":"chart-bar-radius","label":"Chart bar corners","selector":"& .crm-chart-bar","property":"border-radius","desktop":false,"options":[{"id":"square","label":"Square","value":"0"},{"id":"rounded","label":"Rounded","value":"9px 9px 2px 2px"}]},
            {"id":"chart-bar-width","label":"Chart bar width","selector":"& .crm-chart-bar:not(.crm-paired-bars .crm-chart-bar)","property":"width","desktop":false,"options":[{"id":"slim","label":"Slim","value":"min(42%,20px)"},{"id":"wide","label":"Wide","value":"min(78%,38px)"}]},
            {"id":"chart-axis-font","label":"Chart axis text size","selector":"& .crm-chart-axis","property":"font-size","desktop":false,"options":[{"id":"small","label":"Small","value":"8px"},{"id":"large","label":"Large","value":"11px"}]},
            {"id":"chart-axis-color","label":"Chart axis contrast","selector":"& .crm-chart-axis","property":"color","desktop":false,"options":[{"id":"strong","label":"Strong","value":"var(--studio-ink)"},{"id":"muted","label":"Muted","value":"var(--studio-secondary)"}]},
            {"id":"chart-label-font","label":"Chart category text size","selector":"& .crm-chart-column small","property":"font-size","desktop":false,"options":[{"id":"small","label":"Small","value":"8px"},{"id":"large","label":"Large","value":"11px"}]},
            {"id":"chart-grid","label":"Chart grid lines","selector":"& .crm-chart-track","property":"background-image","desktop":false,"options":[{"id":"none","label":"None","value":"none"},{"id":"defined","label":"Defined","value":"repeating-linear-gradient(to top, var(--studio-line) 0 2px, transparent 2px calc(var(--studio-chart-height) / 4))"}]},
            {"id":"chart-gap","label":"Chart column spacing","selector":"& .crm-chart","property":"gap","desktop":false,"options":[{"id":"tight","label":"Tight","value":"1px"},{"id":"wide","label":"Wide","value":"6px"}]},
            {"id":"chart-legend-size","label":"Chart legend text size","selector":"& .crm-chart-legend","property":"font-size","desktop":false,"options":[{"id":"small","label":"Small","value":"10px"},{"id":"large","label":"Large","value":"13px"}]},
            {"id":"chart-tooltip-radius","label":"Chart tooltip corners","selector":"& .crm-chart-tooltip","property":"border-radius","desktop":false,"options":[{"id":"square","label":"Square","value":"2px"},{"id":"round","label":"Round","value":"12px"}]},
            {"id":"pipeline-gap","label":"Pipeline row spacing","selector":"& .crm-pipeline","property":"gap","desktop":false,"options":[{"id":"tight","label":"Tight","value":"7px"},{"id":"wide","label":"Wide","value":"17px"}]},
            {"id":"pipeline-track","label":"Pipeline bar height","selector":"& .crm-pipeline-track","property":"height","desktop":false,"options":[{"id":"thin","label":"Thin","value":"4px"},{"id":"thick","label":"Thick","value":"10px"}]},
            {"id":"pipeline-radius","label":"Pipeline bar corners","selector":"& :is(.crm-pipeline-track,.crm-pipeline-track span)","property":"border-radius","desktop":false,"options":[{"id":"square","label":"Square","value":"0"},{"id":"pill","label":"Pill","value":"999px"}]},
            {"id":"donut-gap","label":"Donut chart legend spacing","selector":"& .crm-donut-layout","property":"gap","desktop":false,"options":[{"id":"tight","label":"Tight","value":"8px"},{"id":"wide","label":"Wide","value":"20px"}]}
        ] },
        { name: "Tables & records", settings: [
            {"id":"table-row-height","label":"Data row height","selector":"&","property":"--crm-data-row","desktop":false,"options":[{"id":"compact","label":"Compact","value":"34px"},{"id":"spacious","label":"Spacious","value":"52px"},{"id":"tall","label":"Tall","value":"58px"}]},
            {"id":"table-text-size","label":"Data cell text size","selector":"& .crm-data-table tbody td","property":"font-size","desktop":false,"options":[{"id":"small","label":"Small","value":"11px"},{"id":"large","label":"Large","value":"14px"}]},
            {"id":"table-cell-padding","label":"Data cell side padding","selector":"& .crm-data-table :is(th,td)","property":"padding-inline","desktop":false,"options":[{"id":"tight","label":"Tight","value":"6px"},{"id":"wide","label":"Wide","value":"16px"}]},
            {"id":"table-header-height","label":"Data header height","selector":"& .crm-data-table thead th","property":"height","desktop":false,"options":[{"id":"compact","label":"Compact","value":"29px"},{"id":"tall","label":"Tall","value":"42px"}]},
            {"id":"table-header-font","label":"Data header text size","selector":"& .crm-data-table thead th","property":"font-size","desktop":false,"options":[{"id":"small","label":"Small","value":"10px"},{"id":"large","label":"Large","value":"13px"}]},
            {"id":"table-header-weight","label":"Data header weight","selector":"& .crm-data-table thead th","property":"font-weight","desktop":false,"options":[{"id":"medium","label":"Medium","value":"500"},{"id":"bold","label":"Bold","value":"750"}]},
            {"id":"table-header-case","label":"Data header style","selector":"& .crm-data-table thead th","property":"text-transform","desktop":false,"options":[{"id":"natural","label":"Natural","value":"none"},{"id":"uppercase","label":"Uppercase","value":"uppercase"}]},
            {"id":"table-header-tone","label":"Data header surface","selector":"& .crm-data-table thead th","property":"background-color","desktop":false,"options":[{"id":"card","label":"Card","value":"var(--studio-surface)"},{"id":"accent","label":"Accent","value":"var(--crm-primary-soft)"}]},
            {"id":"table-line","label":"Table row divider","selector":"& .crm-data-table tbody td","property":"border-bottom-width","desktop":false,"options":[{"id":"none","label":"None","value":"0px"},{"id":"defined","label":"Defined","value":"2px"}]},
            {"id":"table-stripes","label":"Alternating table rows","selector":"& .crm-data-table tbody tr:nth-child(even):not(:hover):not(:focus-within):not([data-selected=true]):not([data-studio-preview-active]) td","property":"background-color","desktop":false,"options":[{"id":"subtle","label":"Subtle","value":"color-mix(in srgb,var(--studio-surface) 95%,var(--studio-ink) 5%)"},{"id":"accent","label":"Accent","value":"color-mix(in srgb,var(--studio-surface) 95%,var(--crm-primary) 5%)"}]},
            {"id":"table-link-weight","label":"Record name weight","selector":"& .crm-data-table [data-studio-anchor] a","property":"font-weight","desktop":false,"options":[{"id":"regular","label":"Regular","value":"450"},{"id":"bold","label":"Bold","value":"750"}]},
            {"id":"record-icon-radius","label":"Record icon corners","selector":"& :is(.crm-data-avatar,.crm-studio-record-icon)","property":"border-radius","desktop":false,"options":[{"id":"square","label":"Square","value":"2px"},{"id":"circle","label":"Circle","value":"50%"}]},
            {"id":"record-subtext","label":"Record secondary text","selector":"& .crm-data-table small","property":"font-size","desktop":false,"options":[{"id":"small","label":"Small","value":"10px"},{"id":"large","label":"Large","value":"12px"}]},
            {"id":"record-gap","label":"Record icon to label spacing","selector":"& :is(.crm-studio-record,.crm-data-person)","property":"gap","desktop":false,"options":[{"id":"tight","label":"Tight","value":"5px"},{"id":"wide","label":"Wide","value":"12px"}]},
            {"id":"table-footer-height","label":"Table footer height","selector":"& .crm-data-footer","property":"min-height","desktop":false,"options":[{"id":"compact","label":"Compact","value":"32px"},{"id":"tall","label":"Tall","value":"48px"}]},
            {"id":"table-footer-size","label":"Table footer text size","selector":"& .crm-data-footer","property":"font-size","desktop":false,"options":[{"id":"small","label":"Small","value":"10px"},{"id":"large","label":"Large","value":"13px"}]},
            {"id":"table-action-radius","label":"Row menu corners","selector":"& .crm-row-menu-panel","property":"border-radius","desktop":false,"options":[{"id":"square","label":"Square","value":"3px"},{"id":"round","label":"Round","value":"14px"}]},
            {"id":"dataset-radius","label":"Dataset panel corners","selector":"& .crm-dataset","property":"border-radius","desktop":false,"options":[{"id":"square","label":"Square","value":"3px"},{"id":"round","label":"Round","value":"16px"}]}
        ] },
        { name: "Forms & controls", settings: [
            {"id":"control-height","label":"Data control height","selector":"&","property":"--crm-data-control","desktop":false,"options":[{"id":"compact","label":"Compact","value":"28px"},{"id":"tall","label":"Tall","value":"37px"}]},
            {"id":"toolbar-padding","label":"Data toolbar vertical padding","selector":"& .crm-data-toolbar","property":"padding-block","desktop":false,"options":[{"id":"tight","label":"Tight","value":"5px"},{"id":"airy","label":"Airy","value":"13px"}]},
            {"id":"toolbar-gap","label":"Data toolbar gap","selector":"& .crm-data-toolbar","property":"gap","desktop":false,"options":[{"id":"tight","label":"Tight","value":"4px"},{"id":"wide","label":"Wide","value":"12px"}]},
            {"id":"toolbar-search-radius","label":"Data search corners","selector":"& .crm-data-search input","property":"border-radius","desktop":false,"options":[{"id":"square","label":"Square","value":"2px"},{"id":"pill","label":"Pill","value":"18px"}]},
            {"id":"filter-radius","label":"Filter select corners","selector":"& .crm-data-filter select","property":"border-radius","desktop":false,"options":[{"id":"square","label":"Square","value":"2px"},{"id":"pill","label":"Pill","value":"18px"}]},
            {"id":"data-button-radius","label":"Data action button corners","selector":"& .crm-data-button","property":"border-radius","desktop":false,"options":[{"id":"square","label":"Square","value":"2px"},{"id":"pill","label":"Pill","value":"18px"}]},
            {"id":"button-radius","label":"Workspace button corners","selector":"& .ws-btn","property":"border-radius","desktop":false,"options":[{"id":"square","label":"Square","value":"2px"},{"id":"pill","label":"Pill","value":"18px"}]},
            {"id":"button-text-size","label":"Workspace button text size","selector":"& .ws-btn","property":"font-size","desktop":false,"options":[{"id":"small","label":"Small","value":"11px"},{"id":"large","label":"Large","value":"14px"}]},
            {"id":"button-weight","label":"Workspace button weight","selector":"& .ws-btn","property":"font-weight","desktop":false,"options":[{"id":"medium","label":"Medium","value":"500"},{"id":"bold","label":"Bold","value":"700"}]},
            {"id":"button-height","label":"Workspace button height","selector":"& .ws-btn","property":"min-height","desktop":false,"options":[{"id":"compact","label":"Compact","value":"29px"},{"id":"tall","label":"Tall","value":"40px"}]},
            {"id":"form-field-radius","label":"Form input corners","selector":"& .ws-content form :is(.form-control,.form-select,input:not([type=checkbox]):not([type=radio]):not([type=hidden]):not([type=file]):not([type=submit]),select,textarea)","property":"border-radius","desktop":false,"options":[{"id":"square","label":"Square","value":"3px"},{"id":"round","label":"Round","value":"12px"}]},
            {"id":"form-field-font","label":"Form input text size","selector":"& .ws-content form :is(.form-control,.form-select,input:not([type=checkbox]):not([type=radio]):not([type=hidden]):not([type=file]),select,textarea)","property":"font-size","desktop":false,"options":[{"id":"medium","label":"Medium","value":"13px"},{"id":"large","label":"Large","value":"15px"}]},
            {"id":"form-label-font","label":"Form label text size","selector":"& .ws-content form :is(.form-label,.pm-form label,label.block,.ws-form label)","property":"font-size","desktop":false,"options":[{"id":"medium","label":"Medium","value":"13px"},{"id":"large","label":"Large","value":"15px"}]},
            {"id":"form-label-weight","label":"Form label weight","selector":"& .ws-content form :is(.form-label,.pm-form label,label.block,.ws-form label)","property":"font-weight","desktop":false,"options":[{"id":"medium","label":"Medium","value":"500"},{"id":"bold","label":"Bold","value":"700"}]},
            {"id":"textarea-height","label":"Text area minimum height","selector":"& .ws-content form textarea","property":"min-height","desktop":false,"options":[{"id":"short","label":"Short","value":"76px"},{"id":"tall","label":"Tall","value":"135px"}]},
            {"id":"form-grid-gap","label":"Form grid spacing","selector":"& .ws-content :is(form.ws-form,form .pm-form-grid,form .grid)","property":"gap","desktop":false,"options":[{"id":"tight","label":"Tight","value":"9px"},{"id":"airy","label":"Airy","value":"18px"}]}
        ] },
        { name: "Status, preview & activity", settings: [
            {"id":"status-radius","label":"Status badge shape","selector":"& .crm-data-table :is(.crm-data-status,.pm-badge)","property":"border-radius","desktop":false,"options":[{"id":"square","label":"Square","value":"2px"},{"id":"pill","label":"Pill","value":"999px"}]},
            {"id":"status-text","label":"Status badge text size","selector":"& .crm-data-table :is(.crm-data-status,.pm-badge)","property":"font-size","desktop":false,"options":[{"id":"small","label":"Small","value":"10px"},{"id":"large","label":"Large","value":"12px"}]},
            {"id":"status-weight","label":"Status badge weight","selector":"& .crm-data-table :is(.crm-data-status,.pm-badge)","property":"font-weight","desktop":false,"options":[{"id":"medium","label":"Medium","value":"500"},{"id":"bold","label":"Bold","value":"750"}]},
            {"id":"status-padding","label":"Status badge side padding","selector":"& .crm-data-table :is(.crm-data-status,.pm-badge)","property":"padding-inline","desktop":false,"options":[{"id":"tight","label":"Tight","value":"4px"},{"id":"wide","label":"Wide","value":"10px"}]},
            {"id":"status-dot","label":"Status dot size","selector":"& .crm-data-status::before","property":"width","desktop":false,"options":[{"id":"small","label":"Small","value":"4px"},{"id":"large","label":"Large","value":"7px"}],"extra":{"small":"height:4px","large":"height:7px"}},
            {"id":"preview-width","label":"Record preview width","selector":"& .crm-studio-preview","property":"width","desktop":false,"options":[{"id":"narrow","label":"Narrow","value":"min(360px,100vw)"},{"id":"wide","label":"Wide","value":"min(560px,100vw)"}]},
            {"id":"preview-title-size","label":"Preview title size","selector":"& .crm-studio-preview-title","property":"font-size","desktop":false,"options":[{"id":"compact","label":"Compact","value":"20px"},{"id":"large","label":"Large","value":"27px"}]},
            {"id":"preview-title-weight","label":"Preview title weight","selector":"& .crm-studio-preview-title","property":"font-weight","desktop":false,"options":[{"id":"medium","label":"Medium","value":"550"},{"id":"heavy","label":"Heavy","value":"800"}]},
            {"id":"preview-padding","label":"Preview body padding","selector":"& .crm-studio-preview-body","property":"padding-inline","desktop":false,"options":[{"id":"tight","label":"Tight","value":"12px"},{"id":"wide","label":"Wide","value":"25px"}]},
            {"id":"preview-field-gap","label":"Preview field spacing","selector":"& .crm-studio-preview-field","property":"padding-block","desktop":false,"options":[{"id":"compact","label":"Compact","value":"7px"},{"id":"airy","label":"Airy","value":"16px"}]},
            {"id":"preview-field-font","label":"Preview field text size","selector":"& .crm-studio-preview-field","property":"font-size","desktop":false,"options":[{"id":"small","label":"Small","value":"11px"},{"id":"large","label":"Large","value":"14px"}]},
            {"id":"preview-control-radius","label":"Preview control corners","selector":"& .crm-studio-preview-control","property":"border-radius","desktop":false,"options":[{"id":"square","label":"Square","value":"2px"},{"id":"round","label":"Round","value":"50%"}]},
            {"id":"timeline-space","label":"Timeline row spacing","selector":"& .crm-timeline-row","property":"padding-block","desktop":false,"options":[{"id":"tight","label":"Tight","value":"5px"},{"id":"airy","label":"Airy","value":"13px"}]},
            {"id":"timeline-radius","label":"Timeline row corners","selector":"& .crm-timeline-row","property":"border-radius","desktop":false,"options":[{"id":"square","label":"Square","value":"0"},{"id":"round","label":"Round","value":"10px"}]},
            {"id":"calendar-radius","label":"Calendar tile corners","selector":"& .crm-calendar-tile","property":"border-radius","desktop":false,"options":[{"id":"square","label":"Square","value":"2px"},{"id":"round","label":"Round","value":"12px"}]},
            {"id":"alert-radius","label":"Feedback alert corners","selector":"& :is(.ws-alert,.alert)","property":"border-radius","desktop":false,"options":[{"id":"square","label":"Square","value":"2px"},{"id":"round","label":"Round","value":"14px"}]}
        ] }
    ];
    const advancedSettings = advancedGroups.flatMap(group => group.settings);
    const advancedById = new Map(advancedSettings.map(setting => [setting.id, setting]));

    function buildAdvancedCss() {
        const scope = '.crm-compact.crm-studio[data-workspace-role="admin"]';
        const lines = ['/* Generated from crm-appearance.js: do not edit manually. */'];
        for (const setting of advancedSettings) {
            for (const choice of setting.options) {
                const selector = 'html[data-crm-opt-' + setting.id + '="' + choice.id + '"] ' + setting.selector.replaceAll('&', scope);
                const extra = setting.extra?.[choice.id];
                const declarations = setting.property + ': ' + choice.value + ' !important;' + (extra ? ' ' + extra + ' !important;' : '');
                const rule = selector + ' { ' + declarations + ' }';
                lines.push(setting.desktop ? '@media (min-width: 961px) { ' + rule + ' }' : rule);
            }
        }
        return lines.join('\n') + '\n';
    }

    function normalizeAdvanced(value) {
        if (!value || typeof value !== 'object' || Array.isArray(value)) return {};
        const result = {};
        for (const setting of advancedSettings) {
            const choice = value[setting.id];
            if (Object.hasOwn(value, setting.id) && setting.options.some(option => option.id === choice)) {
                result[setting.id] = choice;
            }
        }
        return result;
    }

    function optionDatasetKey(id) {
        return 'crmOpt' + id.split('-').map(part => part.charAt(0).toUpperCase() + part.slice(1)).join('');
    }

    const defaults = Object.freeze({ accent: 'ocean-teal', density: 'compact', motion: 'system', sidebar: 'tinted', advanced: Object.freeze({}) });
    const key = 'patrozen-crm-appearance-v1';

    function rgb(hex) {
        return [1, 3, 5].map(index => parseInt(hex.slice(index, index + 2), 16));
    }

    function mix(first, second, amount) {
        const a = rgb(first);
        const b = rgb(second);
        return '#' + a.map((value, index) => Math.round(value * (1 - amount) + b[index] * amount)
            .toString(16).padStart(2, '0')).join('');
    }

    function luminance(hex) {
        const channels = rgb(hex).map(value => {
            const component = value / 255;
            return component <= 0.04045 ? component / 12.92 : ((component + 0.055) / 1.055) ** 2.4;
        });
        return channels[0] * 0.2126 + channels[1] * 0.7152 + channels[2] * 0.0722;
    }

    function contrast(first, second) {
        const values = [luminance(first), luminance(second)].sort((a, b) => b - a);
        return (values[0] + 0.05) / (values[1] + 0.05);
    }

    function ensureContrast(color, background, toward, target = 4.8) {
        if (contrast(color, background) >= target) return color;
        for (let step = 1; step <= 100; step++) {
            const candidate = mix(color, toward, step / 100);
            if (contrast(candidate, background) >= target) return candidate;
        }
        return toward;
    }

    function derive(accent) {
        const button = ensureContrast(accent, '#ffffff', '#000000');
        const lightSoft = mix(accent, '#ffffff', 0.89);
        const darkSoft = mix(accent, '#202d3d', 0.76);
        const sidebar = mix(accent, '#132536', 0.85);

        return {
            'swatch': accent,
            'button': button,
            'button-hover': mix(button, '#000000', 0.12),
            'light-ink': ensureContrast(button, lightSoft, '#000000'),
            'light-soft': lightSoft,
            'dark-ink': ensureContrast(accent, darkSoft, '#ffffff'),
            'dark-soft': darkSoft,
            'sidebar': sidebar,
            'sidebar-hover': mix(sidebar, '#ffffff', 0.10),
            'sidebar-line': mix(sidebar, '#ffffff', 0.21),
            'indicator': mix(accent, '#ffffff', 0.64),
            'chart': accent,
            'chart-dark': ensureContrast(accent, '#202d3d', '#ffffff', 3.2),
            'chart-previous': mix(accent, '#a5b1bd', 0.76),
        };
    }

    function normalize(value) {
        const input = value && typeof value === 'object' ? value : {};
        return {
            accent: palette.some(item => item.id === input.accent) ? input.accent : defaults.accent,
            density: ['compact', 'comfortable'].includes(input.density) ? input.density : defaults.density,
            motion: ['system', 'reduced'].includes(input.motion) ? input.motion : defaults.motion,
            sidebar: ['tinted', 'neutral'].includes(input.sidebar) ? input.sidebar : defaults.sidebar,
            advanced: normalizeAdvanced(input.advanced),
        };
    }

    if (typeof module === 'object' && module.exports) {
        module.exports = { palette, defaults, derive, contrast, normalize, advancedGroups, advancedSettings, buildAdvancedCss, normalizeAdvanced, optionDatasetKey };
    }

    if (typeof document === 'undefined') return;

    const root = document.documentElement;

    function read() {
        try {
            return normalize(JSON.parse(localStorage.getItem(key)));
        } catch {
            return normalize(null);
        }
    }

    let state = read();

    function apply() {
        const selected = palette.find(item => item.id === state.accent);
        const colors = derive(selected.color);

        Object.entries(colors).forEach(([name, color]) => root.style.setProperty(`--crm-preset-${name}`, color));
        root.dataset.crmAccent = state.accent;
        root.dataset.crmDensity = state.density;
        root.dataset.crmMotion = state.motion;
        root.dataset.crmSidebar = state.sidebar;
        for (const setting of advancedSettings) {
            const key = optionDatasetKey(setting.id);
            if (state.advanced[setting.id]) root.dataset[key] = state.advanced[setting.id];
            else if (root.dataset[key] !== undefined) delete root.dataset[key];
        }

        document.querySelectorAll('[data-accent-name]').forEach(label => {
            label.textContent = selected.name;
        });
        document.querySelectorAll('[data-accent-sample]').forEach(sample => {
            sample.style.setProperty('--swatch', selected.color);
        });
        document.querySelectorAll('[data-accent-choice]').forEach(input => {
            input.checked = input.value === selected.id;
        });
        document.querySelectorAll('[data-appearance-choice]').forEach(input => {
            input.checked = input.value === state[input.dataset.appearanceChoice];
        });
        document.querySelectorAll('[data-advanced-choice]').forEach(input => {
            input.value = state.advanced[input.dataset.advancedChoice] || 'default';
        });
    }

    function update(next) {
        state = normalize({ ...state, ...next });
        apply();
        try {
            localStorage.setItem(key, JSON.stringify(state));
        } catch {}
    }

    function renderAdvanced(panel) {
        const container = panel.querySelector('[data-advanced-options]');
        const search = panel.querySelector('[data-appearance-search]');
        const status = panel.querySelector('[data-appearance-status]');
        if (!container || !search || !status) return;

        const renderedGroups = advancedGroups.map(group => {
            const details = document.createElement('details');
            details.className = 'crm-advanced-group';
            const summary = document.createElement('summary');
            const title = document.createElement('span');
            title.textContent = group.name;
            const count = document.createElement('small');
            count.textContent = String(group.settings.length);
            summary.append(title, count);
            details.append(summary);

            const body = document.createElement('div');
            body.className = 'crm-advanced-group-body';

            const rows = group.settings.map(setting => {
                const row = document.createElement('label');
                row.className = 'crm-advanced-row';
                const text = document.createElement('span');
                text.textContent = setting.label;
                const select = document.createElement('select');
                select.dataset.advancedChoice = setting.id;
                for (const option of [{ id: 'default', label: 'Default' }, ...setting.options]) {
                    const item = document.createElement('option');
                    item.value = option.id;
                    item.textContent = option.label;
                    select.append(item);
                }
                select.value = state.advanced[setting.id] || 'default';
                select.addEventListener('change', () => {
                    if (!advancedById.has(setting.id)) return;
                    update({ advanced: { ...state.advanced, [setting.id]: select.value } });
                });
                row.append(text, select);
                body.append(row);
                return { row, setting };
            });

            const resetGroup = document.createElement('button');
            resetGroup.type = 'button';
            resetGroup.className = 'crm-advanced-reset-group';
            resetGroup.textContent = 'Reset ' + group.name.toLowerCase();
            resetGroup.addEventListener('click', () => {
                const changes = { ...state.advanced };
                group.settings.forEach(setting => delete changes[setting.id]);
                update({ advanced: changes });
            });
            body.append(resetGroup);
            details.append(body);
            container.append(details);
            return { details, rows, group };
        });

        let previous = null;
        function filter() {
            const query = search.value.trim().toLowerCase();
            if (query && !previous) previous = renderedGroups.map(item => item.details.open);
            let visible = 0;
            renderedGroups.forEach(({ details, rows, group }, index) => {
                let matches = 0;
                rows.forEach(({ row, setting }) => {
                    const found = !query || [group.name, setting.label, ...setting.options.map(option => option.label)].some(value => value.toLowerCase().includes(query));
                    row.hidden = !found;
                    if (found) matches++;
                });
                details.hidden = matches === 0;
                if (query) details.open = matches > 0;
                else if (previous) details.open = previous[index];
                visible += matches;
            });
            if (!query) previous = null;
            status.textContent = query ? visible + ' matching settings' : advancedSettings.length + ' advanced settings';
        }

        search.addEventListener('input', filter);
        filter();
    }

    apply();

    document.addEventListener('DOMContentLoaded', () => {
        document.querySelectorAll('[data-appearance-panel]').forEach(panel => {
            const grid = panel.querySelector('[data-accent-grid]');
            if (!grid) return;
            const fragment = document.createDocumentFragment();

            families.forEach(([family]) => {
                const group = document.createElement('div');
                group.className = 'crm-accent-family';
                const title = document.createElement('div');
                title.className = 'crm-accent-family-title';
                title.textContent = family;
                group.append(title);

                const row = document.createElement('div');
                row.className = 'crm-accent-swatches';

                palette.filter(item => item.family === family).forEach(item => {
                    const label = document.createElement('label');
                    label.className = 'crm-accent-option';
                    label.style.setProperty('--swatch', item.color);
                    label.title = item.name;
                    const input = document.createElement('input');
                    input.type = 'radio';
                    input.name = 'crm-accent';
                    input.value = item.id;
                    input.dataset.accentChoice = '';
                    input.setAttribute('aria-label', item.name);
                    input.checked = item.id === state.accent;
                    input.addEventListener('change', () => {
                        if (input.checked) update({ accent: input.value });
                    });

                    const swatch = document.createElement('span');
                    swatch.className = 'crm-accent-swatch';
                    swatch.setAttribute('aria-hidden', 'true');
                    label.append(input, swatch);
                    row.append(label);
                });

                group.append(row);
                fragment.append(group);
            });

            grid.replaceChildren(fragment);

            panel.querySelectorAll('[data-appearance-choice]').forEach(input => {
                input.addEventListener('change', () => {
                    if (input.checked) update({ [input.dataset.appearanceChoice]: input.value });
                });
            });

            renderAdvanced(panel);
            panel.querySelector('[data-appearance-reset]')?.addEventListener('click', () => update({
                ...defaults,
                advanced: panel.querySelector('[data-advanced-options]') ? {} : state.advanced,
            }));
            panel.hidden = false;
        });

        apply();
    });

    window.addEventListener('storage', event => {
        if (event.key === key || event.key === null) {
            state = read();
            apply();
        }
    });
})();
