chrome.runtime.onMessage.addListener((request, sender, sendResponse) => {
    if (request.type === 'elementSelected') {
        chrome.storage.local.set({ selectedElement: request.selector });
        chrome.storage.local.set({ content_selected: request.content_selected });
    }
});