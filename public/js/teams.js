
        function bindListFilter(inputId, checkboxesId, containerId) {
            const input = document.getElementById(inputId);
            const checkboxesWrap = document.getElementById(checkboxesId);
            const container = document.getElementById(containerId);
            if (!container) return;

            function getSelectedJobs() {
                if (!checkboxesWrap) return [];
                return Array.from(checkboxesWrap.querySelectorAll('input[type="checkbox"]:checked'))
                    .map((cb) => cb.value.toLowerCase());
            }

            function applyFilters() {
                const query = input ? input.value.trim().toLowerCase() : '';
                const selectedJobs = getSelectedJobs();
                const items = container.querySelectorAll('[data-filter-item]');

                items.forEach((item) => {
                    const haystack = item.getAttribute('data-search') || '';
                    const job = (item.getAttribute('data-job') || '').toLowerCase();

                    const matchesQuery = !query || haystack.includes(query);
                    const matchesJob = selectedJobs.length === 0 || selectedJobs.includes(job);

                    item.style.display = matchesQuery && matchesJob ? '' : 'none';
                });
            }

            if (input) {
                input.addEventListener('input', applyFilters);
            }

            if (checkboxesWrap) {
                checkboxesWrap.addEventListener('change', applyFilters);
            }
        }

        bindListFilter('filter-available-users', 'filter-checkboxes-available-users', 'available-users-list');
        bindListFilter('filter-team-members', 'filter-checkboxes-team-members', 'team-members-list');
  