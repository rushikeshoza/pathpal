import { defineConfig } from "vite";
import laravel from "laravel-vite-plugin";
import { createRequire } from "node:module";
import ckeditor5 from "@ckeditor/vite-plugin-ckeditor5";
import { viteStaticCopy } from "vite-plugin-static-copy";

const require = createRequire(import.meta.url);

export default defineConfig({
    plugins: [
        ckeditor5({
            theme: require.resolve("@ckeditor/ckeditor5-theme-lark"),
        }),
        laravel({
            input: [
                "resources/scss/admin/volt.scss",
                "resources/js/admin/admin.js",
                "resources/js/admin/datatable.js",
                "resources/js/admin/delete.js",
                "resources/js/admin/change-status.js",
                "resources/js/admin/front-user-index.js",
                "resources/js/admin/mood-history-index.js",
                "resources/js/admin/ckeditor.js",
                "resources/js/admin/subscription.js",
                "resources/js/admin/location.js",
                "resources/scss/frontend/app.scss",
                // Page-specific bundles
                "resources/scss/frontend/pages/home.scss",
                "resources/scss/frontend/pages/account-type.scss",
                "resources/scss/frontend/pages/confirm-email.scss",
                "resources/scss/frontend/pages/connection-profile.scss",
                "resources/scss/frontend/pages/connection-profile-bio-update.scss",
                "resources/scss/frontend/pages/forgot-password.scss",
                "resources/scss/frontend/pages/kyc-info.scss",
                "resources/scss/frontend/pages/login-page.scss",
                "resources/scss/frontend/pages/path-selection.scss",
                "resources/scss/frontend/pages/signup-confirm-email.scss",
                "resources/scss/frontend/pages/signin-popup.scss",
                "resources/scss/frontend/pages/signup-workplace.scss",
                "resources/scss/frontend/pages/community.scss",
                "resources/scss/frontend/pages/suggested-profiles.scss",
                "resources/scss/frontend/pages/_connections-list.scss",
                "resources/scss/frontend/pages/workshops.scss",
                "resources/scss/frontend/pages/workshops-details.scss",
                "resources/js/frontend/app.js",
                "resources/js/frontend/community-actions.js",
                "resources/js/admin/workshop.js",
                "resources/scss/frontend/components/connections.scss",
                "resources/scss/frontend/pages/conversations.scss",
                "resources/scss/frontend/pages/dm-page.scss",
                "resources/scss/frontend/pages/frontend-chat-dm.scss",
                "resources/scss/frontend/components/sidebar-connection.scss",
                "resources/js/admin/workplace.js",
                "resources/js/admin/workplace-employee-users.js",
                "resources/js/admin/workplace-employees-import.js",
                "resources/js/frontend/onboarding-scroll.js",
                "resources/js/frontend/onboarding-alert.js",
                "resources/js/admin/affirmation-slot-generate.js",
                'resources/scss/frontend/pages/my-profile.scss',
                'resources/js/frontend/my-profile.js',
                "resources/scss/frontend/components/alert.scss",
                "resources/scss/frontend/components/btn.scss",
                "resources/js/frontend/workshop-meeting.js",
                "resources/scss/frontend/pages/workshop-review-popup.scss",
                "resources/js/frontend/workshop-review.js",
                "resources/scss/frontend/pages/workshops-archieved.scss",
                "resources/js/frontend/workshops-archived.js",
                'resources/js/frontend/my-profile-tabs.js',
                'resources/js/frontend/profile-edit-modal.js',
                'resources/js/frontend/unblock-user-modal.js',
                'resources/js/frontend/profile-widgets.js',
                'resources/js/frontend/custom-select.js',
            ],
            refresh: true,
        }),
        viteStaticCopy({
            apply: ["serve", "build"],
            targets: [
                { src: "resources/images/**/*", dest: "../assets/images" },
                { src: "resources/fonts/**/*", dest: "../assets/fonts" },
                { src: "resources/js/**/*", dest: "../assets/js" },
                { src: "resources/scss/**/*", dest: "../assets/scss" },
            ],
        }),
    ],
});
