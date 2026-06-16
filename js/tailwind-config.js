tailwind.config = {
    darkMode: "class",
    theme: {
        extend: {
            "colors": {
                "inverse-on-surface": "#f0f1f2",
                "surface-container-low": "#f3f4f5",
                "surface-container-high": "#e7e8e9",
                "on-primary-container": "#9dd090",
                "tertiary-fixed": "#ffddb9",
                "surface-container-highest": "#e1e3e4",
                "primary-container": "#2d5a27",
                "surface-dim": "#d9dadb",
                "tertiary-container": "#724600",
                "surface-container-lowest": "#ffffff",
                "on-primary-fixed-variant": "#23501e",
                "inverse-surface": "#2e3132",
                "secondary-fixed": "#e4e2e2",
                "primary": "#154212",
                "inverse-primary": "#a1d494",
                "on-secondary-fixed": "#1b1c1c",
                "outline": "#72796e",
                "background": "#f8f9fa",
                "tertiary": "#533200",
                "surface-bright": "#f8f9fa",
                "on-surface": "#191c1d",
                "on-primary-fixed": "#002201",
                "secondary-container": "#e4e2e2",
                "secondary-fixed-dim": "#c8c6c6",
                "outline-variant": "#c2c9bb",
                "primary-fixed": "#bcf0ae",
                "on-primary": "#ffffff",
                "error": "#ba1a1a",
                "surface-container": "#edeeef",
                "error-container": "#ffdad6",
                "on-secondary-fixed-variant": "#474747",
                "on-surface-variant": "#42493e",
                "surface": "#f8f9fa",
                "primary-fixed-dim": "#a1d494",
                "on-tertiary-fixed-variant": "#663e00",
                "surface-variant": "#e1e3e4",
                "tertiary-fixed-dim": "#ffb961",
                "secondary": "#5e5e5e",
                "on-tertiary-container": "#ffb351",
                "on-background": "#191c1d",
                "on-error": "#ffffff",
                "on-tertiary-fixed": "#2b1700",
                "on-secondary": "#ffffff",
                "on-tertiary": "#ffffff",
                "surface-tint": "#3b6934",
                "on-secondary-container": "#646464",
                "on-error-container": "#93000a"
            },
            "borderRadius": {
                "DEFAULT": "0.25rem",
                "lg": "0.5rem",
                "xl": "0.75rem",
                "full": "9999px"
            },
            "spacing": {
                "margin-desktop": "40px",
                "unit": "8px",
                "gutter": "24px",
                "margin-mobile": "16px",
                "container-max": "1280px"
            },
            "fontFamily": {
                "body-lg": ["Inter"],
                "headline-md": ["Montserrat"],
                "display-lg": ["Montserrat"],
                "body-md": ["Inter"],
                "display-lg-mobile": ["Montserrat"],
                "label-sm": ["Inter"]
            },
            "fontSize": {
                "body-lg": ["18px", {"lineHeight": "28px", "fontWeight": "400"}],
                "headline-md": ["24px", {"lineHeight": "32px", "fontWeight": "600"}],
                "display-lg": ["48px", {"lineHeight": "56px", "letterSpacing": "-0.02em", "fontWeight": "700"}],
                "body-md": ["16px", {"lineHeight": "24px", "fontWeight": "400"}],
                "display-lg-mobile": ["32px", {"lineHeight": "40px", "letterSpacing": "-0.01em", "fontWeight": "700"}],
                "label-sm": ["12px", {"lineHeight": "16px", "letterSpacing": "0.05em", "fontWeight": "600"}]
            }
        }
    }
};
