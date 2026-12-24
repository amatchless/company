/* Amatchless website: menu, contact form and the small bindings used in the pages.
   Theme note: "send" hands the form to window.amxSend() in track.js, which posts it to WordPress
   and calls back to show the thank-you message only once the lead is saved.
   3d.js holds the 3D objects and scroll effects (built with three.js).
   Pages with extra behaviour load one more file after this one: home.js, services.js or blog.js.

   In the HTML:
     data-ref="name"         element used by the script
     data-on="click:name"    event and the action it runs
     data-bind-style / data-bind-attr / data-bind-text    values that change with the page state */
class PageBase {
constructor() { this.state = {}; }
setState(u) { this.state = { ...this.state, ...(typeof u === 'function' ? u(this.state) : u) }; if (this.render) this.render(); }
}

window.PageLogic = class extends PageBase {
state = { m: 0, sent: 0 };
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
send: (e) => { e.preventDefault(); const ok = () => { this.setState({ sent: 1 }); setTimeout(() => { const b = this.root.current && this.root.current.querySelector('[role=status]'); if (b && innerHeight < 1700) scrollTo(0, scrollY + b.getBoundingClientRect().top - 140); }, 40); }; if (window.amxSend) window.amxSend(e.target, ok); }, fd: s ? 'none' : 'grid', sd: s ? 'block' : 'none'
};
}
};

document.addEventListener('DOMContentLoaded', () => {
const page = new window.PageLogic(), vals = () => page.renderVals(), draw = [], rx = /\{\{\s*(\w+)\s*\}\}/g;
document.querySelectorAll('[data-ref]').forEach((e) => { vals()[e.dataset.ref].current = e; });
document.querySelectorAll('[data-on]').forEach((e) => e.dataset.on.split(' ').forEach((x) => { const [ev, name] = x.split(':'); e.addEventListener(ev, (event) => vals()[name](event)); }));
document.querySelectorAll('[data-bind-style]').forEach((e) => { const l = e.dataset.bindStyle.split(';').map((x) => [x.slice(0, x.indexOf(':')).trim(), x.slice(x.indexOf(':') + 1)]); draw.push((v) => l.forEach(([k, t]) => e.style.setProperty(k, t.replace(rx, (_, q) => v[q]).trim()))); });
document.querySelectorAll('[data-bind-attr]').forEach((e) => e.dataset.bindAttr.split(' ').forEach((x) => { const [k, q] = x.split('='); draw.push((v) => e.setAttribute(k, v[q])); }));
document.querySelectorAll('[data-bind-text]').forEach((e) => { const t = e.dataset.bindText; draw.push((v) => { e.textContent = t.replace(rx, (_, q) => v[q]); }); });
page.render = () => { const v = vals(); draw.forEach((d) => d(v)); };
page.render();
page.componentDidMount();
});
