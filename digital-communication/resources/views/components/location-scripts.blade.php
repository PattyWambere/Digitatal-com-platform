<script>
    console.log('Location scripts loaded');
    
    document.addEventListener('DOMContentLoaded', function () {
        console.log('DOM loaded, initializing location scripts');
        
        const province = document.getElementById('province_id');
        const district = document.getElementById('district_id');
        const sector = document.getElementById('sector_id');
        const cell = document.getElementById('cell_id');
        const village = document.getElementById('village_id');

        if (!province || !district || !sector || !cell || !village) {
            console.error('Some location elements not found:', {
                province: !!province,
                district: !!district,
                sector: !!sector,
                cell: !!cell,
                village: !!village
            });
            return;
        }

        function loadOptions(url, target, placeholder) {
            console.log('Loading options from:', url);
            console.log('Target element:', target);
            
            fetch(url)
                .then(response => {
                    console.log('Response status:', response.status);
                    if (!response.ok) {
                        throw new Error(`HTTP error! status: ${response.status}`);
                    }
                    return response.json();
                })
                .then(data => {
                    console.log('Received data:', data);
                    target.innerHTML = `<option value="">${placeholder}</option>`;
                    
                    if (Array.isArray(data) && data.length > 0) {
                        data.forEach(item => {
                            // Use the correct property names from the models
                            const displayName = item.province || item.district || item.sector || item.cell || item.village;
                            if (displayName && item.id) {
                                target.innerHTML += `<option value="${item.id}">${displayName}</option>`;
                            }
                        });
                        console.log(`Loaded ${data.length} options for ${placeholder}`);
                    } else {
                        console.log('No data received or empty array');
                    }
                })
                .catch((error) => {
                    console.error('Error loading options:', error);
                    target.innerHTML = `<option value="">${placeholder} (Error loading)</option>`;
                });
        }

        province.addEventListener('change', () => {
            console.log('Province changed to:', province.value);
            if (province.value) {
                loadOptions(`/locations/districts/${province.value}`, district, 'Select District');
            } else {
                district.innerHTML = '<option value="">Select District</option>';
            }
            sector.innerHTML = '<option value="">Select Sector</option>';
            cell.innerHTML = '<option value="">Select Cell</option>';
            village.innerHTML = '<option value="">Select Village</option>';
        });

        district.addEventListener('change', () => {
            console.log('District changed to:', district.value);
            if (district.value) {
                loadOptions(`/locations/sectors/${district.value}`, sector, 'Select Sector');
            } else {
                sector.innerHTML = '<option value="">Select Sector</option>';
            }
            cell.innerHTML = '<option value="">Select Cell</option>';
            village.innerHTML = '<option value="">Select Village</option>';
        });

        sector.addEventListener('change', () => {
            console.log('Sector changed to:', sector.value);
            if (sector.value) {
                loadOptions(`/locations/cells/${sector.value}`, cell, 'Select Cell');
            } else {
                cell.innerHTML = '<option value="">Select Cell</option>';
            }
            village.innerHTML = '<option value="">Select Village</option>';
        });

        cell.addEventListener('change', () => {
            console.log('Cell changed to:', cell.value);
            if (cell.value) {
                loadOptions(`/locations/villages/${cell.value}`, village, 'Select Village');
            } else {
                village.innerHTML = '<option value="">Select Village</option>';
            }
        });

        console.log('Location scripts initialized successfully');
    });
</script>
