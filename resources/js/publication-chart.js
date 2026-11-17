export function initPublicationChart(alpine) {
    alpine.data('publicationChart', (publications) => ({
        publications,

        get total() {
            return this.publications.reduce((sum, publication) => sum + publication.value, 0);
        },

        get chartDescription() {
            if (this.total === 0) {
                return 'Diagram lingkaran publikasi kosong';
            }

            return `Diagram lingkaran publikasi berdasarkan jenis: ${this.publications
                .map((publication) => `${publication.label} ${this.percentage(publication.value)}%`)
                .join(', ')}`;
        },

        get chartLabels() {
            let start = 0;

            return this.publications.map((publication) => {
                const percentage = this.percentage(publication.value);
                const middleAngle = (start + (publication.value / this.total) * 50) * 3.6;
                const radians = (middleAngle * Math.PI) / 180;
                const left = 50 + Math.sin(radians) * 30;
                const top = 50 - Math.cos(radians) * 30;
                start += (publication.value / this.total) * 100;

                return {
                    label: publication.label,
                    percentage,
                    style: {
                        left: `${left}%`,
                        top: `${top}%`,
                    },
                };
            });
        },

        get chartStyle() {
            if (this.total === 0) {
                return { background: '#e5e7eb' };
            }

            let start = 0;
            const slices = this.publications.map((publication) => {
                const end = start + (publication.value / this.total) * 100;
                const slice = `${publication.color} ${start}% ${end}%`;
                start = end;

                return slice;
            });

            return { background: `conic-gradient(${slices.join(', ')})` };
        },

        percentage(value) {
            return Math.round((value / this.total) * 100);
        },
    }));
}
