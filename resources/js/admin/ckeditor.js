import { List } from "@ckeditor/ckeditor5-list";
import { Link } from "@ckeditor/ckeditor5-link";
import { Heading } from "@ckeditor/ckeditor5-heading";
import { Paragraph } from "@ckeditor/ckeditor5-paragraph";
import { Essentials } from "@ckeditor/ckeditor5-essentials";
import { Autoformat } from "@ckeditor/ckeditor5-autoformat";
import { BlockQuote } from "@ckeditor/ckeditor5-block-quote";
import { Bold, Italic } from "@ckeditor/ckeditor5-basic-styles";
import { ClassicEditor as ClassicEditorBase } from "@ckeditor/ckeditor5-editor-classic";

export default class ClassicEditor extends ClassicEditorBase { }

document.querySelectorAll(".ckeditor").forEach(domInstance => {
    ClassicEditor
        .create(domInstance, {
            plugins: [
                Link,
                List,
                Bold,
                Italic,
                Heading,
                Paragraph,
                Essentials,
                Autoformat,
                BlockQuote,
            ],
            link: {
                defaultProtocol: "https://",
            },
            toolbar: [
                "bold",
                "link",
                "undo",
                "redo",
                "italic",
                "heading",
                "blockQuote",
                "bulletedList",
                "numberedList",
            ],
        })
        .then((editor) => {
            if (!window.__ckeditorInstances) {
                window.__ckeditorInstances = new Map();
            }
            const key = domInstance.getAttribute("id") || domInstance.getAttribute("name") || domInstance;
            window.__ckeditorInstances.set(key, editor);

            const maxRaw = domInstance.getAttribute("data-maxlength");
            const maxLen = maxRaw ? Number.parseInt(String(maxRaw), 10) : NaN;
            if (Number.isFinite(maxLen) && maxLen > 0) {
                let lastValidData = editor.getData();

                editor.model.document.on("change:data", () => {
                    const data = editor.getData();
                    const hintEl = domInstance.parentElement.querySelector(".form-text");
                    
                    if (typeof data === "string" && data.length <= maxLen) {
                        lastValidData = data;
                        if (hintEl) {
                            hintEl.classList.remove("text-danger", "fw-bold");
                        }
                        return;
                    }

                    // If we're here, we exceeded it.
                    if (hintEl) {
                        hintEl.classList.add("text-danger", "fw-bold");
                    }

                    // Show alert on large paste only to avoid spamming while typing
                    const diff = data.length - lastValidData.length;
                    if (diff > 50) {
                        // eslint-disable-next-line no-alert
                        window.alert(
                            `The content you are trying to paste exceeds the maximum limit of ${maxLen} characters.\n\n` +
                            `Please reduce the content and try again.`
                        );
                    }

                    editor.setData(lastValidData);
                });
            }
        })
        .catch(error => {
            console.error(error);
        });
});

window.syncCkeditorToTextarea = function syncCkeditorToTextarea() {
    const instances = window.__ckeditorInstances;
    if (!instances || typeof instances.forEach !== "function") {
        return;
    }

    instances.forEach((editor, key) => {
        if (!editor || typeof editor.getData !== "function") {
            return;
        }

        let el = null;
        if (typeof key === "string") {
            el = document.getElementById(key) || document.querySelector(`[name="${CSS.escape(key)}"]`);
        } else if (key && typeof key === "object") {
            el = key;
        }

        if (!el) {
            return;
        }

        el.value = editor.getData();
    });
};
