let currentHighlight = null;
let isSelectionMode = false;

function getUniqueSelector(element) {
    if (element.id) {
        return `#${element.id}`;
    }

    const path = [];
    let current = element;

    while (current && current.nodeType === Node.ELEMENT_NODE) {
        let selector = current.nodeName.toLowerCase();
        if (current.id) {
            selector += `#${current.id}`;
            path.unshift(selector);
            break;
        }

        if (current.className && typeof current.className === 'string') {
            const classes = current.className.trim().split(/\s+/).join('.');
            if (classes) {
                selector += `.${classes}`;
            }
        }

        if (current.parentElement) {
            const siblings = Array.from(current.parentElement.children);
            const index = siblings.indexOf(current);
            if (siblings.length > 1) {
                selector += `:nth-child(${index + 1})`;
            }
        }

        path.unshift(selector);
        current = current.parentElement;
        if (path.length >= 5) break;
    }

    return path.join(' > ');
}

function highlightElement(event) {
    if (!isSelectionMode) return;

    event.stopPropagation();

    if (currentHighlight) {
        currentHighlight.style.outline = '';
        currentHighlight.style.backgroundColor = '';
    }
    currentHighlight = event.target;
    currentHighlight.style.outline = '3px solid #8224E3';
    currentHighlight.style.backgroundColor = 'rgba(130, 36, 227, 0.1)';
}

function removeHighlight(event) {
    if (!isSelectionMode) return;

    if (currentHighlight && event.target === currentHighlight) {
        currentHighlight.style.outline = '';
        currentHighlight.style.backgroundColor = '';
    }
}

function selectElement(event) {
    if (!isSelectionMode) return;

    event.preventDefault();
    event.stopPropagation();

    const target = event.target;

    const selector = getUniqueSelector(target);
    const content_selected = target.innerHTML;

    console.log('Element selected:', selector);

    chrome.runtime.sendMessage({
        type: 'elementSelected',
        selector: selector,
        content_selected: content_selected
    }, (response) => {
        if (chrome.runtime.lastError) {
            console.error('Error sending message:', chrome.runtime.lastError);
        } else {
            console.log('Selector sent to background');
        }
    });

    target.style.outline = '3px solid #22c55e';
    target.style.backgroundColor = 'rgba(34, 197, 94, 0.2)';

    setTimeout(() => {
        target.style.outline = '';
        target.style.backgroundColor = '';
    }, 500);
    cleanup();
}

function handleEscape(event) {
    if (event.key === 'Escape' && isSelectionMode) {
        cleanup();
        console.log('Selection cancelled by user');
    }
}

function cleanup() {
    isSelectionMode = false;

    document.removeEventListener('mouseover', highlightElement, true);
    document.removeEventListener('mouseout', removeHighlight, true);
    document.removeEventListener('click', selectElement, true);
    document.removeEventListener('keydown', handleEscape);

    if (currentHighlight) {
        currentHighlight.style.outline = '';
        currentHighlight.style.backgroundColor = '';
        currentHighlight = null;
    }

    const indicator = document.getElementById('yowl-selection-indicator');
    if (indicator) {
        indicator.remove();
    }
}

function showSelectionIndicator() {
    let indicator = document.getElementById('yowl-selection-indicator');
    if (indicator) {
        indicator.remove();
    }

    indicator = document.createElement('div');
    indicator.id = 'yowl-selection-indicator';
    indicator.style.cssText = `
        position: fixed;
        top: 20px;
        left: 50%;
        transform: translateX(-50%);
        background: #8224E3;
        color: white;
        padding: 12px 24px;
        border-radius: 8px;
        font-family: system-ui, -apple-system, sans-serif;
        font-size: 14px;
        font-weight: 500;
        z-index: 999999;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        pointer-events: none;
        animation: slideDown 0.3s ease-out;
    `;
    indicator.innerHTML = `
        <div style="text-align: center;">
            <div style="font-weight: 600; margin-bottom: 4px;">Selection Mode Actived</div>
            <div style="font-size: 12px; opacity: 0.9;">Click on an item • Esc to cancel</div>
        </div>
    `;

    const style = document.createElement('style');
    style.textContent = `
        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateX(-50%) translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateX(-50%) translateY(0);
            }
        }
    `;
    document.head.appendChild(style);

    document.body.appendChild(indicator);
}

chrome.runtime.onMessage.addListener((request, sender, sendResponse) => {
    if (request.type === 'startSelection') {
        console.log('Starting selection mode...');
        cleanup();
        isSelectionMode = true;
        showSelectionIndicator();

        document.addEventListener('mouseover', highlightElement, true);
        document.addEventListener('mouseout', removeHighlight, true);
        document.addEventListener('click', selectElement, true);
        document.addEventListener('keydown', handleEscape);

        console.log('Selection mode activated - hover over elements');
        sendResponse({ success: true });
    }
    return true;
});

console.log('Yowl content script loaded');