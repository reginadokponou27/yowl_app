document.addEventListener("DOMContentLoaded", function () {
    const form = document.getElementById("form");
    const formlogout = document.getElementById("formlogout");
    const formpost = document.getElementById("formpost");
    const categories = document.getElementById("categories");
    const divlogin = document.getElementById("login");
    const divpost = document.getElementById("post");
    const selectElementBtn = document.getElementById('select-element');
    const selectedElementDisplay = document.getElementById('selected-element-display');
    const contentElementDisplay = document.getElementById('content-selected-element-display');

    let elementSelector = null;
    let elementContent = null;
    let user = null;
    let token = null;

    function setAuthData(userData, authToken) {
        user = userData;
        token = authToken;
        chrome.storage.local.set({
            userToken: JSON.stringify(userData),
            authToken: authToken
        });
    }

    function clearAuthData() {
        chrome.storage.local.remove(['userToken', 'authToken']);
        user = null;
        token = null;
    }

    async function login(credentials) {
        const url = "http://127.0.0.1:8000/api/login";
        try {
            const res = await fetch(url, {
                method: "POST",
                headers: { "Accept": "application/json", "Content-Type": "application/json" },
                body: JSON.stringify(credentials),
            });
            if (!res.ok) throw new Error(`Response status: ${res.status}`);
            const response = await res.json();
            setAuthData(response.user, response.access_token);
        } catch (error) {
            console.error("Failed to login:", error);
        }
    }

    async function fetchCategories() {
        const url = "http://127.0.0.1:8000/api/categories";
        try {
            const res = await fetch(url, {
                method: "GET",
                headers: { "Accept": "application/json", Authorization: `Bearer ${token}` },
            });
            if (!res.ok) throw new Error(`Response status: ${res.status}`);
            return await res.json();
        } catch (error) {
            console.error("Failed to fetch categories:", error);
            return [];
        }
    }

    async function loadCategories() {
        const categoriesData = await fetchCategories();
        if (categoriesData && categoriesData.length > 0) {
            categories.innerHTML = '<option value="" disabled selected>Choose a category</option>';
            categoriesData.forEach(category => {
                const option = document.createElement('option');
                option.text = category.name;
                option.value = category.id;
                categories.appendChild(option);
            });
        }
    }

    async function addPost(params) {
        const url = "http://127.0.0.1:8000/api/comments";
        try {
            const res = await fetch(url, {
                method: "POST",
                headers: { "Accept": "application/json", "Content-Type": "application/json", Authorization: `Bearer ${token}` },
                body: JSON.stringify(params),
            });
            if (!res.ok) throw new Error(`Response status: ${res.status}`);
            return await res.json();
        } catch (error) {
            console.error("Failed to create post:", error);
        }
    }

    async function initializePopup() {
        chrome.storage.local.get(['authToken', 'userToken', 'selectedElement', 'content_selected'], (result) => {
            token = result.authToken || null;
            user = result.userToken ? JSON.parse(result.userToken) : null;

            if (token) {
                divpost.style.display = "block";
                divlogin.style.display = "none";
                loadCategories();

                if (result.selectedElement) {
                    elementSelector = result.selectedElement;
                    selectedElementDisplay.textContent = `Selected item: ${elementSelector}`;
                    selectedElementDisplay.style.display = 'block';
                }

                if (result.content_selected) {
                    elementContent= result.content_selected;
                    contentElementDisplay.textContent = `Selected item: ${elementContent}`;
                    contentElementDisplay.style.display = 'block';
                }
            } else {
                divlogin.style.display = "block";
                divpost.style.display = "none";
            }
        });
    }

    selectElementBtn.addEventListener('click', async () => {
        const [tab] = await chrome.tabs.query({ active: true, currentWindow: true });

        try {
            await chrome.scripting.executeScript({
                target: { tabId: tab.id },
                files: ['content_script.js']
            });
        } catch (error) {
            console.log('Content script already injected or error:', error);
        }

        chrome.tabs.sendMessage(tab.id, { type: 'startSelection' }, (response) => {
            if (chrome.runtime.lastError) {
                console.error('Error sending message:', chrome.runtime.lastError);
            }
        });

        window.close(); //close the popup when entering selection mode
    });

    formlogout.addEventListener("submit", function (event) {
        event.preventDefault();
        clearAuthData();
        initializePopup();
    });

    form.addEventListener("submit", async function (event) {
        event.preventDefault();
        const email = this.email.value;
        const password = this.password.value;
        if (email && password) {
            await login({ email, password });
            initializePopup();
        }
    });

    formpost.addEventListener("submit", async function (event) {
        event.preventDefault();
        const content = this.content.value;
        const categoryid = categories.value;
        const [tab] = await chrome.tabs.query({ active: true, currentWindow: true });
        const activeTabUrl = tab.url;

        if (content && categoryid && user?.id && activeTabUrl) {
            const params = {
                content: content,
                category_id: categoryid,
                url: activeTabUrl,
                parent_id: null,
                element_selector: elementSelector,
                commented_text_snippet: elementContent
            };
            await addPost(params);
            chrome.storage.local.remove('selectedElement');
            chrome.storage.local.remove('content_selected')
            window.close();
        } else {
            console.error("Form data is missing.");
        }
    });

    initializePopup();
});