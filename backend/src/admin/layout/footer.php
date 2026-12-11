        </div>
    </main>
</div>
<?php if (isset($storedImages)): ?>
    <div class="image-library-modal" data-image-library hidden>
        <div class="image-library-backdrop" data-image-library-close></div>
        <section class="image-library-dialog" role="dialog" aria-modal="true" aria-label="Image library">
            <header class="image-library-tabs">
                <button class="active" type="button" data-image-library-tab="library">Select File</button>
                <button type="button" data-image-library-tab="upload">Upload File</button>
                <button class="image-library-close" type="button" data-image-library-close aria-label="Close">x</button>
            </header>

            <div class="image-library-toolbar" data-image-library-panel="library">
                <select data-image-library-sort>
                    <option value="newest">Sort by newest</option>
                    <option value="oldest">Sort by oldest</option>
                    <option value="name">Sort by name</option>
                </select>
                <label class="image-library-selected-only">
                    <input type="checkbox" data-image-library-selected-only>
                    <span>Selected Only</span>
                </label>
                <input type="search" placeholder="Search your files" data-image-library-search>
            </div>

            <div class="image-library-body" data-image-library-panel="library">
                <div class="image-library-grid" data-image-library-grid>
                    <?php foreach ($storedImages as $image): ?>
                        <button
                            class="image-library-card"
                            type="button"
                            data-image-library-card
                            data-url="<?= e($image["url"]) ?>"
                            data-name="<?= e(strtolower($image["name"])) ?>"
                            data-mtime="<?= (int)$image["mtime"] ?>"
                        >
                            <span class="image-library-thumb"><img src="<?= e($image["url"]) ?>" alt="<?= e($image["name"]) ?>"></span>
                            <strong><?= e($image["name"]) ?></strong>
                            <small><?= e(formatBytes($image["size"])) ?></small>
                        </button>
                    <?php endforeach; ?>
                    <?php if (!$storedImages): ?>
                        <p class="image-library-empty">No stored images yet. Upload a new image to start your library.</p>
                    <?php endif; ?>
                </div>
            </div>

            <div class="image-library-upload-panel" data-image-library-panel="upload" hidden>
                <button class="image-library-upload-drop" type="button" data-image-library-upload-trigger>
                    <span>Drop files here, paste or <b>Browse</b></span>
                </button>
            </div>

            <footer class="image-library-actions">
                <div>
                    <span><b data-image-library-count>0</b> File selected</span>
                    <button type="button" data-image-library-clear>Clear</button>
                </div>
                <div class="image-library-steps">
                    <button type="button" data-image-library-prev>Prev</button>
                    <button type="button" data-image-library-next>Next</button>
                </div>
                <button class="image-library-add" type="button" data-image-library-add>Add Files</button>
            </footer>
        </section>
    </div>
<?php endif; ?>
<script>
document.addEventListener("DOMContentLoaded", () => {
    const modal = document.querySelector("[data-image-library]");
    if (!modal) return;

    const cards = Array.from(modal.querySelectorAll("[data-image-library-card]"));
    const grid = modal.querySelector("[data-image-library-grid]");
    const search = modal.querySelector("[data-image-library-search]");
    const sort = modal.querySelector("[data-image-library-sort]");
    const selectedOnly = modal.querySelector("[data-image-library-selected-only]");
    const count = modal.querySelector("[data-image-library-count]");
    const addButton = modal.querySelector("[data-image-library-add]");
    const uploadTrigger = modal.querySelector("[data-image-library-upload-trigger]");
    const uploadDropText = uploadTrigger ? uploadTrigger.innerHTML : "";
    let activeField = null;
    let selectedUrl = "";

    const setPreview = (field, src) => {
        const preview = field.querySelector("[data-image-picker-preview]");
        if (!preview || !src) return;
        preview.innerHTML = "";
        const img = document.createElement("img");
        img.src = src;
        img.alt = "Selected image";
        preview.appendChild(img);
    };

    const setTab = (tab) => {
        modal.querySelectorAll("[data-image-library-tab]").forEach((button) => {
            button.classList.toggle("active", button.dataset.imageLibraryTab === tab);
        });
        modal.querySelectorAll("[data-image-library-panel]").forEach((panel) => {
            panel.hidden = panel.dataset.imageLibraryPanel !== tab;
        });
    };

    const syncSelection = () => {
        cards.forEach((card) => card.classList.toggle("selected", card.dataset.url === selectedUrl));
        count.textContent = selectedUrl ? "1" : "0";
    };

    const filterCards = () => {
        const query = (search.value || "").trim().toLowerCase();
        const only = selectedOnly.checked;
        cards.forEach((card) => {
            const matchesText = !query || card.dataset.name.includes(query);
            const matchesSelected = !only || card.dataset.url === selectedUrl;
            card.hidden = !(matchesText && matchesSelected);
        });
    };

    const sortCards = () => {
        const sorted = [...cards].sort((a, b) => {
            if (sort.value === "oldest") return Number(a.dataset.mtime) - Number(b.dataset.mtime);
            if (sort.value === "name") return a.dataset.name.localeCompare(b.dataset.name);
            return Number(b.dataset.mtime) - Number(a.dataset.mtime);
        });
        sorted.forEach((card) => grid.appendChild(card));
    };

    const makeCard = (image) => {
        const card = document.createElement("button");
        card.className = "image-library-card";
        card.type = "button";
        card.dataset.imageLibraryCard = "";
        card.dataset.url = image.url;
        card.dataset.name = image.name.toLowerCase();
        card.dataset.mtime = image.mtime;
        card.innerHTML = `
            <span class="image-library-thumb"><img src="${image.url}" alt="${image.name}"></span>
            <strong>${image.name}</strong>
            <small>${image.size_label}</small>
        `;
        card.addEventListener("click", () => {
            selectedUrl = card.dataset.url;
            syncSelection();
            filterCards();
        });
        cards.unshift(card);
        grid.prepend(card);
        return card;
    };

    const selectImage = (url) => {
        if (!activeField || !url) return;
        selectedUrl = url;
        activeField.querySelector("[data-image-picker-value]").value = selectedUrl;
        activeField.querySelector("[data-image-picker-file]").value = "";
        setPreview(activeField, selectedUrl);
        syncSelection();
        filterCards();
    };

    const uploadImageFile = async (file) => {
        if (!activeField || !file) return;

        const formData = new FormData();
        formData.append("library_image", file);
        formData.append("folder", activeField.dataset.imagePickerFolder || "products");

        uploadTrigger.disabled = true;
        uploadTrigger.innerHTML = "<span>Uploading...</span>";

        try {
            const response = await fetch("/admin/image-upload.php", {
                method: "POST",
                body: formData,
            });
            const result = await response.json();

            if (!response.ok || !result.ok) {
                throw new Error(result.error || "Upload failed.");
            }

            makeCard(result.image);
            selectImage(result.image.url);
            setTab("library");
            sort.value = "newest";
            sortCards();
            filterCards();
        } catch (error) {
            alert(error.message);
        } finally {
            uploadTrigger.disabled = false;
            uploadTrigger.innerHTML = uploadDropText;
        }
    };

    document.querySelectorAll("[data-image-picker-open]").forEach((button) => {
        button.addEventListener("click", () => {
            activeField = button.closest(".image-picker-field");
            selectedUrl = activeField.querySelector("[data-image-picker-value]").value || "";
            modal.hidden = false;
            document.body.classList.add("image-library-open");
            setTab("library");
            sortCards();
            syncSelection();
            filterCards();
        });
    });

    modal.querySelectorAll("[data-image-library-close]").forEach((button) => {
        button.addEventListener("click", () => {
            modal.hidden = true;
            document.body.classList.remove("image-library-open");
        });
    });

    modal.querySelectorAll("[data-image-library-tab]").forEach((button) => {
        button.addEventListener("click", () => setTab(button.dataset.imageLibraryTab));
    });

    cards.forEach((card) => {
        card.addEventListener("click", () => {
            selectedUrl = card.dataset.url;
            syncSelection();
            filterCards();
        });
    });

    [search, selectedOnly].forEach((control) => control.addEventListener("input", filterCards));
    sort.addEventListener("change", () => {
        sortCards();
        filterCards();
    });

    modal.querySelector("[data-image-library-clear]").addEventListener("click", () => {
        selectedUrl = "";
        if (activeField) activeField.querySelector("[data-image-picker-value]").value = "";
        syncSelection();
        filterCards();
    });

    addButton.addEventListener("click", () => {
        if (!activeField || !selectedUrl) return;
        selectImage(selectedUrl);
        modal.hidden = true;
        document.body.classList.remove("image-library-open");
    });

    uploadTrigger.addEventListener("click", () => {
        if (activeField) activeField.querySelector("[data-image-picker-file]").click();
    });

    document.querySelectorAll("[data-image-picker-file]").forEach((input) => {
        input.addEventListener("change", () => {
            const file = input.files && input.files[0];
            if (!file) return;
            uploadImageFile(file);
        });
    });
});
</script>
</body>
</html>
