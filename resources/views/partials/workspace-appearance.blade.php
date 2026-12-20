<details class="crm-top-menu crm-appearance-menu" data-top-menu data-appearance-panel hidden>
    <summary class="crm-appearance-trigger" aria-label="Appearance settings" title="Appearance">
        <span class="crm-accent-sample" data-accent-sample aria-hidden="true"></span>
        <span class="crm-appearance-trigger-label">Appearance</span>
    </summary>
    <div class="crm-top-dropdown crm-appearance-dropdown">
        <div class="crm-appearance-heading"><strong>Appearance</strong><button type="button" data-appearance-reset>Reset</button></div>
        @if(($workspaceUser->role ?? null) === 'admin')
        <details class="crm-advanced-group crm-appearance-palette">
            <summary><span>Accent color</span><strong data-accent-name>Ocean teal</strong></summary>
            <div class="crm-accent-grid" data-accent-grid role="group" aria-label="64 accent colors"></div>
        </details>
        @else
        <div class="crm-appearance-row"><span>Accent color</span><strong data-accent-name>Ocean teal</strong></div>
        <div class="crm-accent-grid" data-accent-grid role="group" aria-label="64 accent colors"></div>
        @endif
        <fieldset class="crm-appearance-field">
            <legend>Density</legend>
            <div class="crm-segmented">
                <label><input type="radio" name="crm-density" value="compact" data-appearance-choice="density" checked><span>Compact</span></label>
                <label><input type="radio" name="crm-density" value="comfortable" data-appearance-choice="density"><span>Comfortable</span></label>
            </div>
        </fieldset>
        <fieldset class="crm-appearance-field">
            <legend>Motion</legend>
            <div class="crm-segmented">
                <label><input type="radio" name="crm-motion" value="system" data-appearance-choice="motion" checked><span>System</span></label>
                <label><input type="radio" name="crm-motion" value="reduced" data-appearance-choice="motion"><span>Reduced</span></label>
            </div>
        </fieldset>
        <fieldset class="crm-appearance-field">
            <legend>Sidebar</legend>
            <div class="crm-segmented">
                <label><input type="radio" name="crm-sidebar" value="tinted" data-appearance-choice="sidebar" checked><span>Tinted</span></label>
                <label><input type="radio" name="crm-sidebar" value="neutral" data-appearance-choice="sidebar"><span>Neutral</span></label>
            </div>
        </fieldset>
        @if(($workspaceUser->role ?? null) === 'admin')
        <div class="crm-advanced-heading">
            <strong>Advanced appearance</strong>
            <span data-appearance-status role="status" aria-live="polite"></span>
        </div>
        <label class="crm-appearance-search">
            <span class="crm-sr-only">Search advanced settings</span>
            <input type="search" data-appearance-search placeholder="Search settings…" autocomplete="off">
        </label>
        <div class="crm-advanced-options" data-advanced-options></div>
        @endif
    </div>
</details>
