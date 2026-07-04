(function () {
    function getNoImagePlaceholder(width, height, label) {
        var w = width || 280;
        var h = height || 180;
        var text = label || "No Image";
        var svg = "<svg xmlns=\"http://www.w3.org/2000/svg\" width=\"" + w + "\" height=\"" + h + "\"><rect width=\"100%\" height=\"100%\" fill=\"#BBDEFB\"/><text x=\"50%\" y=\"50%\" dominant-baseline=\"middle\" text-anchor=\"middle\" fill=\"#1976D2\" font-family=\"Arial, sans-serif\" font-size=\"16\">" + text + "</text></svg>";
        return "data:image/svg+xml;charset=UTF-8," + encodeURIComponent(svg);
    }

    function normalizeImages(rawImages) {
        if (Array.isArray(rawImages)) {
            return rawImages.filter(Boolean).map(String);
        }

        if (typeof rawImages === "string") {
            var trimmed = rawImages.trim();
            if (!trimmed) return [];

            try {
                var parsed = JSON.parse(trimmed);
                if (Array.isArray(parsed)) {
                    return parsed.filter(Boolean).map(String);
                }
            } catch (e) {
                // Not JSON; treat as plain path/url.
            }

            return [trimmed];
        }

        return [];
    }

    function isBlockedPlaceholderUrl(url) {
        return typeof url === "string" && url.indexOf("via.placeholder.com") !== -1;
    }

    function resolveImageUrl(imagePath, options) {
        var opts = options || {};
        var width = opts.width || 280;
        var height = opts.height || 180;
        var label = opts.label || "No Image";

        if (!imagePath) {
            return getNoImagePlaceholder(width, height, label);
        }

        if (typeof imagePath === "string" && imagePath.indexOf("http") === 0) {
            return isBlockedPlaceholderUrl(imagePath)
                ? getNoImagePlaceholder(width, height, label)
                : imagePath;
        }

        if (typeof imagePath === "string" && imagePath.indexOf("/") === 0) {
            return imagePath;
        }

        return "/storage/" + imagePath;
    }

    function handleImageError(img, originalPath, options) {
        if (!img) return;

        var opts = options || {};
        var width = opts.width || 280;
        var height = opts.height || 180;
        var label = opts.label || "No Image";
        var placeholder = getNoImagePlaceholder(width, height, label);

        if (!originalPath || originalPath === "[" || originalPath === "]") {
            img.src = placeholder;
            return;
        }

        if (typeof originalPath === "string" && originalPath.indexOf("http") === 0) {
            if (isBlockedPlaceholderUrl(originalPath)) {
                img.src = placeholder;
                return;
            }

            if (img.src !== originalPath) {
                img.src = originalPath;
                return;
            }

            img.src = placeholder;
            return;
        }

        var fallbacks = [
            "/storage/" + originalPath,
            "/public/storage/" + originalPath,
            String(originalPath),
            placeholder
        ];

        var currentSrc = img.src;
        var nextFallback = null;

        for (var i = 0; i < fallbacks.length; i += 1) {
            var value = fallbacks[i];
            var fullUrl = value.indexOf("http") === 0 || value.indexOf("data:") === 0
                ? value
                : window.location.origin + value;

            if (currentSrc !== fullUrl) {
                nextFallback = value;
                break;
            }
        }

        img.src = nextFallback || placeholder;
    }

    window.IwakMartImageUtils = {
        getNoImagePlaceholder: getNoImagePlaceholder,
        normalizeImages: normalizeImages,
        resolveImageUrl: resolveImageUrl,
        handleImageError: handleImageError,
        isBlockedPlaceholderUrl: isBlockedPlaceholderUrl
    };
})();
