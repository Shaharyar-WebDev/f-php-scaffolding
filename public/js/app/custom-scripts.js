document.addEventListener("DOMContentLoaded", function () {
    // Wait a bit for Livewire to initialize
    setTimeout(() => {
        if (window.NProgress) {
            // console.log(window.NProgress);
            const originalDone = window.NProgress.done;
            let startTime = null;

            const originalStart = window.NProgress.start;
            window.NProgress.start = function () {
                startTime = Date.now();
                return originalStart.call(this);
            };

            window.NProgress.done = function (force) {
                if (!force) {
                    // ALWAYS animate to completion, regardless of speed
                    const currentProgress = this.status || 0;

                    if (currentProgress < 0.9) {
                        // If we're not near completion, animate to 90% first
                        this.set(0.9);
                        setTimeout(() => originalDone.call(this, true), 200);
                    } else {
                        // If we're already near completion, just finish smoothly
                        setTimeout(() => originalDone.call(this, true), 100);
                    }
                    return this;
                }
                // Only allow force completion
                return originalDone.call(this, force);
            };
        }
    }, 100);
    if (!window.NProgress) {
        console.warn("failed to load NProgress.");
        return;
    } else {
        document.addEventListener("livewire:init", () => {
            Livewire.hook("commit.prepare", () => window.NProgress.start());
            Livewire.hook("commit", ({ succeed }) =>
                succeed(() => queueMicrotask(() => window.NProgress.done()))
            );
        });
    }
});
