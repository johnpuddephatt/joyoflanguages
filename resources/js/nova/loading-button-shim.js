/**
 * Nova 4.35 removed the globally-registered `LoadingButton` component in favour
 * of the `<Button>` component from `laravel-nova-ui`, which packages have to
 * import explicitly. `outl1ne/nova-settings` (every 5.x release) still renders
 * `<LoadingButton>`, so Vue can't resolve it and leaves an inert
 * `<loadingbutton>` custom element in the DOM — the "Save settings" button
 * looks unstyled and, because it isn't a real <button type="submit">, doesn't
 * submit the form either.
 *
 * This re-registers a minimal `LoadingButton` backed by Nova's own
 * `DefaultButton`. Remove it once the app is on Nova 5 + nova-settings 6.x,
 * which uses `<Button>` directly.
 */
Nova.booting((app) => {
    // Bail out if a future Nova/package version provides it again.
    if (app.component("LoadingButton")) return;

    app.component("LoadingButton", {
        inheritAttrs: false,

        props: {
            processing: { type: Boolean, default: false },
            disabled: { type: Boolean, default: false },
        },

        render() {
            return Vue.h(
                Vue.resolveComponent("DefaultButton"),
                {
                    ...this.$attrs,
                    disabled: this.disabled || this.processing,
                    class: this.processing
                        ? "opacity-50 cursor-not-allowed"
                        : null,
                },
                { default: () => this.$slots.default?.() }
            );
        },
    });
});
