<?php

// Label the FAQ title field as a question in the editor.
add_filter('enter_title_here', function ($placeholder, $post) {
    return $post->post_type === 'd11z_faq' ? 'Enter question (title)' : $placeholder;
}, 10, 2);

// Rename the title column and add an answer column to the FAQ list.
add_filter('manage_d11z_faq_posts_columns', function ($columns) {
    $result = [];

    foreach ($columns as $key => $label) {
        $result[$key] = $key === 'title' ? 'Question' : $label;

        if ($key === 'title') {
            $result['answer'] = 'Answer';
        }
    }

    return $result;
});

// Display answers and provide raw content for authorized Quick Edit users.
add_action('manage_d11z_faq_posts_custom_column', function ($column, $post_id) {
    if ($column === 'answer') {
        echo wp_kses_post(wpautop(get_post_field('post_content', $post_id)));

        if (current_user_can('edit_post', $post_id)) {
            $answer = get_post_field('post_content', $post_id, 'raw');
            echo '<script type="application/json" class="d11z-faq-answer-data">' .
                wp_json_encode($answer, JSON_HEX_TAG | JSON_HEX_AMP) . '</script>';
        }
    }
}, 10, 2);

// Add an answer textarea to FAQ Quick Edit.
add_action('quick_edit_custom_box', function ($column, $post_type) {
    if ($column !== 'answer' || $post_type !== 'd11z_faq') {
        return;
    }

    echo '<fieldset class="d11z-faq-answer-editor">
        <label>
            <span class="title">Answer</span>
            <textarea rows="3" disabled></textarea>
        </label>
        <p class="d11z-faq-answer-error">Unable to load the answer. Use the full editor instead.</p>
    </fieldset>';
}, 10, 2);

// Validate and save changed answers through WordPress's post sanitization.
add_filter('wp_insert_post_data', function ($data, $postarr, $unsanitized_postarr, $update) {
    if (!$update || $data['post_type'] !== 'd11z_faq' || !wp_doing_ajax()
        || !isset($_POST['action'], $_POST['d11z_faq_answer'])
        || $_POST['action'] !== 'inline-save') {
        return $data;
    }

    $post_id = (int) $postarr['ID'];
    if (!isset($_POST['post_ID']) || !is_scalar($_POST['post_ID']) || (int) $_POST['post_ID'] !== $post_id) {
        return $data;
    }

    if (!is_string($_POST['d11z_faq_answer'])
        || !isset($_POST['_inline_edit']) || !is_string($_POST['_inline_edit'])
        || !wp_verify_nonce(wp_unslash($_POST['_inline_edit']), 'inlineeditnonce')
        || !current_user_can('edit_post', $post_id)) {
        wp_die('Unable to save the FAQ answer.', '', ['response' => 403]);
    }

    $data['post_content'] = sanitize_post_field('post_content', $_POST['d11z_faq_answer'], $post_id, 'db');
    return $data;
}, 10, 4);

// Keep FAQ Quick Edit focused on the question and answer.
add_action('admin_head-edit.php', function () {
    $screen = get_current_screen();

    if (!$screen || $screen->post_type !== 'd11z_faq') {
        return;
    }

    echo '<style>
        .inline-edit-d11z_faq .inline-edit-col-left .inline-edit-col > :not(:first-child),
        .inline-edit-d11z_faq .inline-edit-wrapper > fieldset:not(.inline-edit-col-left):not(.d11z-faq-answer-editor) {
            display: none;
        }
        .inline-edit-d11z_faq .d11z-faq-answer-editor label {
            display: flex;
            align-items: flex-start;
        }
        .inline-edit-d11z_faq .d11z-faq-answer-editor label .title {
            flex: 0 0 6em;
        }
        .inline-edit-d11z_faq .d11z-faq-answer-editor textarea {
            flex: 1;
            min-width: 0;
            resize: vertical;
        }
    </style>';
});

// Populate Quick Edit answers and report failed save requests.
add_action('admin_footer-edit.php', function () {
    $screen = get_current_screen();

    if (!$screen || $screen->post_type !== 'd11z_faq') {
        return;
    }

    echo '<script>
        (() => {
            const faqTitleLabel = document.querySelector(".inline-edit-d11z_faq .inline-edit-col-left label .title");
            if (faqTitleLabel) {
                faqTitleLabel.textContent = "Question";
            }

            document.addEventListener("click", (event) => {
                const button = event.target.closest("#the-list .editinline");
                if (!button) return;

                const row = button.closest("tr");
                const source = row.querySelector(".d11z-faq-answer-data");
                const editor = document.getElementById("edit-" + row.id.replace("post-", ""));
                if (!source || !editor) return;

                const textarea = editor.querySelector(".d11z-faq-answer-editor textarea");
                if (!textarea) return;
                try {
                    textarea.value = JSON.parse(source.textContent);
                } catch (error) {
                    return;
                }
                textarea.disabled = false;
                editor.querySelector(".d11z-faq-answer-error").hidden = true;
                textarea.addEventListener("input", () => {
                    textarea.name = "d11z_faq_answer";
                });
            });

            jQuery(document).ajaxError((event, xhr, settings) => {
                if (typeof settings.data !== "string") return;
                const params = new URLSearchParams(settings.data);
                if (params.get("action") !== "inline-save" || params.get("post_type") !== "d11z_faq") return;

                const editor = document.getElementById("edit-" + params.get("post_ID"));
                if (!editor) return;

                const notice = editor.querySelector(".inline-edit-save .notice-error");
                if (!notice) return;
                const message = xhr.status === 403
                    ? "Unable to save. Check your permissions and reload the page."
                    : "Unable to save changes. Please try again.";
                notice.querySelector(".error").textContent = message;
                notice.classList.remove("hidden");
                jQuery("table.widefat .spinner").removeClass("is-active");
                if (window.wp && wp.a11y) wp.a11y.speak(message);
            });
        })();
    </script>';
});