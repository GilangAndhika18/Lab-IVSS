export function initMemberPublicationChart(alpine) {
    alpine.data('memberPublicationChart', (members) => ({
        members,

        get total() {
            return this.members.reduce((sum, member) => sum + member.value, 0);
        },

        get chartDescription() {
            if (this.members.length === 0) {
                return 'Diagram batang jumlah publikasi member kosong';
            }

            return `Diagram batang jumlah publikasi setiap member: ${this.members
                .map((member) => `${member.label} sebanyak ${member.value} publikasi`)
                .join(', ')}`;
        },

        get maxValue() {
            return Math.max(...this.members.map((member) => member.value), 1);
        },

        get chartBars() {
            return this.members.map((member) => ({
                ...member,
                height: (member.value / this.maxValue) * 100,
            }));
        },
    }));
}