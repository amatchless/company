/* Behaviour for this page only. The shared part (menu, form, bindings) is in site.js */
window.PageLogic = class extends PageBase {
state = { m: 0, sent: 0, w: 1, p: 4, n: 0 };
root = { current: null };
wrap = { current: null }; stage = { current: null }; still = { current: null }; cv = { current: null }; h = { current: null }; cap1 = { current: null }; cap2 = { current: null }; cap3 = { current: null }; work = { current: null }; pic = { current: null }; f = { x: null, y: null, tx: null, ty: null, r: 0 }; pp = 0;
componentDidMount() {
let n = 0;
const go = () => { if (!this.root.current) return; if (!window.AM) { if (n++ < 80) this.w8 = setTimeout(go, 100); return; } this.off = window.AM.mount(this.root.current, { tick: (t, vh, m) => this.frame(t, vh, m) }); try { this.s3 = window.AM.home(this.cv.current); } catch (e) { this.cv.current.style.display = 'none'; } this.t0 = performance.now(); this.rs = () => this.size(); addEventListener('resize', this.rs); this.size(); if (this.s3 && !this.live) this.s3.draw(0, { x: 0, y: 0 }, 1, 1); };
go();
this.key = (e) => { if (e.key === 'Escape' && this.state.m) this.toggle(0); };
addEventListener('keydown', this.key);
}
componentWillUnmount() { clearTimeout(this.w8); removeEventListener('keydown', this.key); document.body.style.overflow = ''; if (this.off) this.off(); removeEventListener('resize', this.rs); if (this.s3) this.s3.free(); }
toggle(m) { document.body.style.overflow = m ? 'hidden' : ''; this.setState({ m }); }
size() {
const s = this.stage.current; if (!s) return;
this.live = !!this.s3 && !matchMedia('(prefers-reduced-motion: reduce)').matches && innerHeight < 1700;
s.style.height = this.live && innerWidth > 900 ? Math.max(600, innerHeight) + 'px' : 'clamp(600px, 100vh, 900px)';
this.still.current.style.visibility = this.live ? 'hidden' : ''; this.cv.current.style.visibility = this.live ? '' : 'hidden';
this.wrap.current.style.height = this.live ? s.offsetHeight * 4.6 + 'px' : 'auto';
if (this.s3) this.s3.size(s.offsetWidth, s.offsetHeight); this.dirty = true;
}
frame(t, vh, m) {
const w = this.wrap.current, s = this.stage.current; if (!w || !s) return;
const r = w.getBoundingClientRect(), run = r.height - s.offsetHeight;
if (this.s3 && r.bottom > 0) {
const goal = run > 10 ? Math.min(1, Math.max(0, -r.top / run)) : 0;
this.pp += (goal - this.pp) * 0.14; const p = this.pp;
const k = Math.min(1, (t - this.t0) / 2200);
this.s3.draw(p, m, t / 1000, 1 - Math.pow(1 - k, 4));
const band = (a, b, c, d) => Math.min(1, Math.max(0, (p - a) / (b - a))) * (1 - Math.min(1, Math.max(0, (p - c) / (d - c))));
const hs = this.h.current, o = 1 - Math.min(1, Math.max(0, (p - 0.03) / 0.12));
hs.children[0].children[0].style.transform = 'translateX(' + -(1 - o) * 60 + 'vw)'; hs.children[0].children[1].style.transform = 'translateX(' + (1 - o) * 60 + 'vw)'; hs.children[1].style.opacity = o; hs.style.visibility = o < 0.01 ? 'hidden' : 'visible';
this.cap1.current.style.opacity = band(0.24, 0.31, 0.42, 0.48); this.cap2.current.style.opacity = band(0.6, 0.65, 0.71, 0.76); this.cap3.current.style.opacity = band(0.9, 0.96, 2, 3);
}
const pc = this.pic.current, f = this.f;
if (f.tx !== null) {
if (f.x === null) { f.x = f.tx; f.y = f.ty; }
const ox = f.x; f.x += (f.tx - f.x) * 0.1; f.y += (f.ty - f.y) * 0.1; f.r += ((f.x - ox) * 0.55 - f.r) * 0.12;
pc.style.right = 'auto'; pc.style.left = '0'; pc.style.top = '0'; pc.style.transform = 'translate(' + (f.x - pc.offsetWidth / 2) + 'px,' + (f.y - pc.offsetHeight / 2) + 'px) rotate(' + Math.max(-14, Math.min(14, f.r)) + 'deg)';
}
}
wmove(e) { if (e.pointerType === 'touch') return; const el = this.work.current, r = el.getBoundingClientRect(), pc = this.pic.current; if (this.f.x === null) { const b = pc.getBoundingClientRect(); this.f.x = b.left - r.left + b.width / 2; this.f.y = b.top - r.top + b.height / 2; } const hw = pc.offsetWidth / 2; this.f.tx = Math.max(r.width * 0.635 + hw, Math.min(r.width * 0.985 - hw, e.clientX - r.left)); this.f.ty = e.clientY - r.top; }
renderVals() {
const o = this.state.m, s = this.state.sent, P = [["leads that slip through the cracks", "a system that catches and follows up every one"], ["too much manual, repetitive work", "automation and AI to take it off your team"], ["tools that don't talk to each other", "one piece of software that joins them up"], ["customers who can't find us online", "to show up on Google, Maps and in AI answers"], ["ad spend that doesn't pay back", "campaigns judged on sales, not clicks"], ["a brand with no reach", "creators and content people remember"]];
return {
root: this.root, menu: () => this.toggle(o ? 0 : 1), mo: o ? '1' : '0', mx: o ? 'true' : 'false', mt: o ? 'Close' : 'Menu', mv: o ? 'visible' : 'hidden', mc: o ? 'inset(0% 0% 0% 0%)' : 'inset(0% 0% 100% 0%)', md: o ? '0s' : '.55s',
send: (e) => { e.preventDefault(); const ok = () => { this.setState({ sent: 1 }); setTimeout(() => { const b = this.root.current && this.root.current.querySelector('[role=status]'); if (b && innerHeight < 1700) scrollTo(0, scrollY + b.getBoundingClientRect().top - 140); }, 40); }; if (window.amxSend) window.amxSend(e.target, ok); }, fd: s ? 'none' : 'grid', sd: s ? 'block' : 'none', wrap: this.wrap, stage: this.stage, still: this.still, cv: this.cv, h: this.h, cap1: this.cap1, cap2: this.cap2, cap3: this.cap3, work: this.work, pic: this.pic, wmove: (e) => this.wmove(e), an: this.state.n % 2 ? 'upB' : 'upA', has: P[this.state.p][0], need: P[this.state.p][1], ...Object.fromEntries([...Array(6)].flatMap((_, i) => [['w' + i, () => { if (this.state.w !== i) this.setState({ w: i }); }], ['o' + i, i === this.state.w ? 1 : 0.62], ['c' + i, i === this.state.w ? 'inset(0% 0% 0% 0%)' : 'inset(100% 0% 0% 0%)'], ['s' + i, i === this.state.w ? 1 : 1.2], ['z' + i, i === this.state.w ? 2 : 1]])), ...Object.fromEntries(P.flatMap((_, i) => [['p' + i, () => this.setState((s) => ({ p: i, n: s.n + 1 }))], ['on' + i, i === this.state.p ? 'true' : 'false'], ['pbg' + i, i === this.state.p ? '#000000' : '#ffffff'], ['pfg' + i, i === this.state.p ? '#ffffff' : '#000000']]))
};
}
};
