import Collapse from '@alpinejs/collapse';
import Sort    from '@alpinejs/sort';

document.addEventListener('alpine:init', () => {
    Alpine.plugin(Collapse);
    Alpine.plugin(Sort);
});
