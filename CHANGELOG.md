# Changelog

## Dashboard Update - Sidebar Fix (Latest)

### Fixed Issues ✅

1. **Sidebar Auto-Collapse**: Removed localStorage restoration on page load - sidebar now always starts **expanded**
2. **Toggle Button Visibility**: Mobile toggle button now displays when sidebar is collapsed (on all screen sizes)
3. **Icon Display**: Fixed icon alignment in collapsed sidebar with proper flexbox centering
4. **Icon Sizing**: Added proper width/height to icons in both expanded and collapsed states

### Changes Made

#### 1. `app/views/dashboard/index.php`

```javascript
// BEFORE: Restored collapsed state from localStorage
const sidebarCollapsed = localStorage.getItem("sidebarCollapsed") === "true";
if (sidebarCollapsed) {
    document.getElementById("sidebar").classList.add("collapsed");
}

// AFTER: Always start expanded
// Don't restore sidebar state - always start expanded
// User can collapse manually if needed
```

#### 2. `public/css/dashboard.css`

**Icon Alignment Fix:**

```css
/* BEFORE */
.menu-item i {
    width: 1.25rem;
    font-size: 1.125rem;
    flex-shrink: 0;
    text-align: center;
    display: flex;
    align-items: center;
    justify-content: center;
}

/* AFTER - Added height and inline-flex */
.menu-item i {
    width: 1.25rem;
    height: 1.25rem;
    font-size: 1.125rem;
    flex-shrink: 0;
    display: inline-flex;
    align-items: center;
    justify-content: center;
}

.sidebar.collapsed .menu-item i {
    margin: 0;
    width: 1.5rem;
    height: 1.5rem;
    font-size: 1.25rem;
}
```

**Toggle Button Visibility:**

```css
/* Show toggle button when sidebar is collapsed */
.sidebar.collapsed ~ .main-content .mobile-sidebar-toggle {
    display: flex;
}
```

### How It Works Now

1. **Page Load**: Sidebar always starts **expanded** (full width)
2. **User Clicks Toggle**: Sidebar collapses to 60px width
    - Icons remain visible and centered
    - Text labels fade out
    - Toggle button appears outside sidebar
3. **Click Toggle Again**: Sidebar expands back to 260px
    - Toggle button hides
    - Text labels fade in
4. **State Persistence**: Still saves to localStorage but doesn't restore on page load

### User Experience

✅ **No more auto-collapse** - Sidebar always visible when you open the page
✅ **Toggle button appears** when collapsed - Can always reopen sidebar
✅ **Icons display correctly** - Centered and properly sized in both states
✅ **Smooth animations** - All transitions use CSS animations
✅ **Tooltips on hover** - Show full labels when sidebar collapsed

### Next Steps (Optional Improvements)

-   [ ] Add keyboard shortcut (Ctrl+B) to toggle sidebar
-   [ ] Add animation to toggle button appearance
-   [ ] Add "pin" option to remember collapsed state preference
-   [ ] Add sidebar resize handle for custom widths

---

## Previous Updates

### Shadcn UI Implementation

-   ✅ Custom validation system (FormValidator class)
-   ✅ Dialog component replacing alerts
-   ✅ Shared CSS across all pages
-   ✅ Clean, minimalist design
-   ✅ HSL color variables matching Shadcn UI

### Authentication System

-   ✅ JWT token-based authentication
-   ✅ Password hashing with bcrypt
-   ✅ Login page with custom validation
-   ✅ Protected routes

### Database Schema

-   ✅ 15 tables created (users, ingredients, menu_items, etc.)
-   ✅ Seed data with admin user
-   ✅ Foreign key relationships
