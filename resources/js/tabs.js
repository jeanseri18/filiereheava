export default function tabs(initialTab) {
    return {
        selectedTab: initialTab,

        moveTab(event) {
            const buttons = [...event.currentTarget.querySelectorAll('[role="tab"]')];
            const current = buttons.indexOf(event.target);
            if (current < 0) return;

            const offsets = { ArrowLeft: -1, ArrowRight: 1 };
            let next = current + (offsets[event.key] ?? 0);
            if (event.key === 'Home') next = 0;
            if (event.key === 'End') next = buttons.length - 1;
            if (next === current && !['Home', 'End'].includes(event.key)) return;

            event.preventDefault();
            const tab = buttons[(next + buttons.length) % buttons.length];
            this.selectedTab = tab.dataset.tab;
            tab.focus();
        },
    };
}
