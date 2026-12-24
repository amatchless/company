/* Behaviour for this page only. The shared part (menu, form, bindings) is in site.js */
window.PageLogic = class extends PageBase {
state = { m: 0, sent: 0, w: 4 };
root = { current: null };
componentDidMount() {
let n = 0;
const go = () => { if (!this.root.current) return; if (!window.AM) { if (n++ < 80) this.w8 = setTimeout(go, 100); return; } this.off = window.AM.mount(this.root.current); };
go();
this.key = (e) => { if (e.key === 'Escape' && this.state.m) this.toggle(0); };
addEventListener('keydown', this.key);
}
componentWillUnmount() { clearTimeout(this.w8); removeEventListener('keydown', this.key); document.body.style.overflow = ''; if (this.off) this.off(); }
toggle(m) { document.body.style.overflow = m ? 'hidden' : ''; this.setState({ m }); }

renderVals() {
const o = this.state.m, s = this.state.sent;
return {
root: this.root, menu: () => this.toggle(o ? 0 : 1), mo: o ? '1' : '0', mx: o ? 'true' : 'false', mt: o ? 'Close' : 'Menu', mv: o ? 'visible' : 'hidden', mc: o ? 'inset(0% 0% 0% 0%)' : 'inset(0% 0% 100% 0%)', md: o ? '0s' : '.55s',
send: (e) => { e.preventDefault(); const ok = () => { this.setState({ sent: 1 }); setTimeout(() => { const b = this.root.current && this.root.current.querySelector('[role=status]'); if (b && innerHeight < 1700) scrollTo(0, scrollY + b.getBoundingClientRect().top - 140); }, 40); }; if (window.amxSend) window.amxSend(e.target, ok); }, fd: s ? 'none' : 'grid', sd: s ? 'block' : 'none', ...Object.fromEntries([...Array(9)].flatMap((_, i) => [['w' + i, () => { if (this.state.w !== i) this.setState({ w: i }); }], ['o' + i, i === this.state.w ? 1 : 0.62], ['c' + i, i === this.state.w ? 'inset(0% 0% 0% 0%)' : 'inset(100% 0% 0% 0%)'], ['s' + i, i === this.state.w ? 1 : 1.2], ['z' + i, i === this.state.w ? 2 : 1]]))
};
}
};
