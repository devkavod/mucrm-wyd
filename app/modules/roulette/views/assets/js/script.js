window.rouletteCase = window.rouletteCase || function (config) {
    return {
        prizes: config.prizes || [],
        spinUrl: config.spinUrl,
        csrf: config.csrf,
        cost: config.cost,
        balance: config.balance,
        coinName: config.coinName,
        loggedIn: config.loggedIn,
        reel: [],
        offset: 0,
        spinning: false,
        busy: false,
        message: 'Clique para abrir a caixa!',
        messageError: false,
        pendingWin: null,
        cardWidth: 122,

        init() {
            this.buildIdleReel();
            this.$nextTick(() => this.centerIdle());
        },

        rarityClass(rarity) {
            return ({
                blue: 'bg-[#1a2332]', purple: 'bg-[#241a32]', pink: 'bg-[#321a28]',
                red: 'bg-[#321a1a]', gold: 'bg-[#322a14]'
            })[rarity] || 'bg-[#1a2332]';
        },
        rarityGlow(rarity) {
            return ({
                blue: 'bg-gradient-to-t from-blue-600/50 to-transparent',
                purple: 'bg-gradient-to-t from-purple-600/50 to-transparent',
                pink: 'bg-gradient-to-t from-pink-500/50 to-transparent',
                red: 'bg-gradient-to-t from-red-600/50 to-transparent',
                gold: 'bg-gradient-to-t from-amber-400/50 to-transparent'
            })[rarity] || 'bg-gradient-to-t from-blue-600/40 to-transparent';
        },
        rarityBar(rarity) {
            return ({
                blue: 'bg-blue-500', purple: 'bg-purple-500', pink: 'bg-pink-500',
                red: 'bg-red-500', gold: 'bg-amber-400'
            })[rarity] || 'bg-blue-500';
        },

        pickRandomPrize() {
            if (!this.prizes.length) return null;
            return this.prizes[Math.floor(Math.random() * this.prizes.length)];
        },

        buildIdleReel() {
            const items = [];
            for (let i = 0; i < 40; i++) {
                const p = this.pickRandomPrize();
                if (p) items.push(Object.assign({}, p));
            }
            this.reel = items;
        },

        centerIdle() {
            const width = this.$refs.viewport ? this.$refs.viewport.clientWidth : 700;
            const mid = Math.floor(this.reel.length / 2);
            this.offset = (width / 2) - (mid * this.cardWidth) - (this.cardWidth / 2);
        },

        waitFrames(count) {
            return new Promise((resolve) => {
                const step = () => {
                    count -= 1;
                    if (count <= 0) {
                        resolve();
                        return;
                    }
                    requestAnimationFrame(step);
                };
                requestAnimationFrame(step);
            });
        },

        async spin() {
            if (this.busy || this.spinning || !this.loggedIn || !this.prizes.length) return;

            this.busy = true;
            this.messageError = false;
            this.message = 'Sorteando prêmio...';
            this.pendingWin = null;

            try {
                const response = await fetch(this.spinUrl, {
                    method: 'POST',
                    credentials: 'same-origin',
                    headers: {
                        'Accept': 'application/json',
                        'Content-Type': 'application/x-www-form-urlencoded',
                        'X-CSRF-TOKEN': this.csrf,
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: '_token=' + encodeURIComponent(this.csrf)
                });
                const data = await response.json();

                if (!data.sucesso) {
                    this.message = data.mensagem || 'Não foi possível girar.';
                    this.messageError = true;
                    this.busy = false;
                    return;
                }

                this.balance = (typeof data.balance === 'number') ? data.balance : this.balance;
                this.pendingWin = data;
                this.message = 'Abrindo...';
                await this.animateToWinner(data);
            } catch (e) {
                this.message = 'Falha na comunicação com o servidor.';
                this.messageError = true;
                this.spinning = false;
                this.busy = false;
                this.pendingWin = null;
            }
        },

        async animateToWinner(data) {
            const winner = this.prizes.find(function (p) { return p.id === data.prize_id; }) || {
                id: data.prize_id, name: data.nome, image: data.imagem, rarity: data.rarity
            };
            const total = 60;
            const winIndex = 45 + Math.floor(Math.random() * 5);
            const items = [];

            for (let i = 0; i < total; i++) {
                if (i === winIndex) {
                    items.push(Object.assign({}, winner));
                } else {
                    const p = this.pickRandomPrize();
                    items.push(Object.assign({}, p || winner));
                }
            }

            //Reseta do zero SEM transição (evita transitionend falso no 2º giro)
            this.spinning = false;
            this.reel = items;
            this.offset = 0;

            await this.$nextTick();
            await this.waitFrames(2);

            // Só agora liga a animação e vai até o prêmio
            const width = this.$refs.viewport ? this.$refs.viewport.clientWidth : 700;
            const jitter = (Math.random() * 40) - 20;
            const endOffset = (width / 2) - (winIndex * this.cardWidth) - (this.cardWidth / 2) + jitter;

            this.spinning = true;
            await this.$nextTick();
            this.offset = endOffset;
        },

        onSpinEnd(event) {
            if (event && event.target !== event.currentTarget) return;
            if (event && event.propertyName && event.propertyName !== 'transform') return;
            if (!this.spinning || !this.pendingWin) return;

            this.message = 'Parabéns! Você ganhou: ' + this.pendingWin.nome;
            this.messageError = false;
            this.spinning = false;
            this.busy = false;
            this.pendingWin = null;
        }
    };
};
