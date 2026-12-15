/* ===========================================================
   Alpha Moussa Sow — i18n (FR/EN)
   - [data-i18n="key"]            → innerHTML (textContent for <title>)
   - [data-i18n-attr="attr:key"]  → attribute (several separated by ;)
   - .i18n-fr / .i18n-en          → dynamic content (DB) rendered in both
                                    languages; CSS shows the one that
                                    matches <html lang>.
   Persists the chosen language in localStorage ("portfolio-lang").
   =========================================================== */

const SAMI18N = (() => {
  const STORAGE_KEY = "portfolio-lang";

  const dict = {
    fr: {
      "meta.home.title": "Alpha Moussa Sow — Développeur web et systèmes d'information",
      "meta.about.title": "À propos et compétences — Alpha Moussa Sow",
      "meta.skills.title": "Compétences — Alpha Moussa Sow",
      "meta.experience.title": "Parcours — Alpha Moussa Sow",
      "meta.projects.title": "Projets — Alpha Moussa Sow",
      "meta.contact.title": "Contact — Alpha Moussa Sow",

      "a11y.skip": "Aller au contenu",
      "nav.main.label": "Navigation principale",
      "nav.mobile.label": "Navigation mobile",
      "nav.footer.label": "Liens de pied de page",
      "lang.label": "Choix de la langue",
      "nav.home": "Accueil",
      "nav.about": "À propos",
      "nav.skills": "Compétences",
      "nav.experience": "Parcours",
      "nav.projects": "Projets",
      "nav.contact": "Contact",

      "hero.eyebrow": "Portfolio — Alpha Moussa Sow",
      "hero.title": "Développeur web et systèmes d'information, formation MIAGE",
      "hero.lead": "Développeur chez Sawa Mind Group à Conakry, je conçois des applications web, des plateformes métier et des sites. J'analyse d'abord les processus, puis je développe l'outil qui y répond.",
      "hero.cta.projects": "Voir les projets",
      "hero.cta.contact": "Me contacter",

      "marquee.label": "Technologies utilisées",

      "home.work.eyebrow": "Ce que je fais",
      "home.work.title": "Ce que je construis",
      "home.card1.eyebrow": "Interface",
      "home.card1.title": "Des interfaces claires et utiles",
      "home.card1.text": "Je conçois des pages lisibles, rapides et adaptées au mobile, avec un bon équilibre entre esthétique et clarté.",
      "home.card2.eyebrow": "Back-end",
      "home.card2.title": "Logique métier",
      "home.card2.text": "Je développe les fonctionnalités dont une organisation a besoin : gestion, réservation, commandes, rôles et suivi.",
      "home.card3.eyebrow": "Données",
      "home.card3.title": "Des données fiables",
      "home.card3.text": "J'organise les informations pour qu'elles soient claires et exploitables, et cohérentes dans les interfaces comme dans les processus.",
      "home.card4.eyebrow": "Approche",
      "home.card4.title": "Répondre à un vrai besoin",
      "home.card4.text": "Je commence par comprendre le problème, puis je choisis la solution la plus simple, durable et utile pour l'utilisateur.",
      "home.card4.stat": "Licence MIAGE · Développeur chez Sawa Mind Group",
      "home.skills.link": "Voir toutes mes compétences",
      "home.featured.eyebrow": "Projets",
      "home.featured.title": "Projets phares",
      "home.featured.more": "Voir tous les projets",
      "home.cta.title": "Un projet, une question ?",
      "home.cta.text": "Écrivez-moi par e-mail, par téléphone ou sur WhatsApp.",
      "home.cta.btn": "Me contacter",

      "project.role": "Mon rôle",
      "project.visit": "Voir le site",
      "project.details": "Voir la fiche",

      "about.eyebrow": "À propos",
      "about.title": "Qui je suis",
      "about.lead": "Développeur web et systèmes d'information à Conakry : mon parcours, ma façon de travailler et les technologies que j'utilise réellement.",
      "about.card.role": "Développeur — Sawa Mind Group",
      "about.card.edu": "Licence MIAGE — Université Kofi Annan de Guinée, 2023–2026",
      "about.card.lang": "Français (langue de scolarité), anglais (courant)",
      "about.card.base": "Basé à",
      "about.panel.eyebrow": "Présentation",
      "about.panel.title": "Je crée des solutions numériques utiles, simples et bien pensées.",
      "about.p1": "Je suis Alpha Moussa Sow, développeur web et systèmes d'information. J'ai suivi une Licence MIAGE (Méthodes Informatiques Appliquées à la Gestion des Entreprises) à l'Université Kofi Annan de Guinée, de 2023 à 2026 : une formation qui associe développement logiciel, gestion et systèmes d'information.",
      "about.p2": "Depuis octobre 2026, je suis développeur chez Sawa Mind Group à Conakry. J'ai créé et mis en ligne le site de l'entreprise, et je développe la plateforme Super App après avoir analysé ses processus métier.",
      "about.p3": "J'utilise aussi des outils d'aide au développement par IA, en complément d'une bonne compréhension du code et d'une démarche de projet claire.",
      "about.quote": "« Je préfère une solution utile et bien faite à une interface lourde et inutile. »",
      "about.avatar.alt": "Portrait d'Alpha Moussa Sow",
      "about.method.eyebrow": "Méthode",
      "about.method.title": "Comment je travaille",
      "about.method1.title": "1. Comprendre le besoin",
      "about.method1.text": "J'identifie le vrai problème, l'objectif de la solution et son utilité pour l'utilisateur final.",
      "about.method2.title": "2. Concevoir simplement",
      "about.method2.text": "Je modélise les données et les processus (Merise), puis je cherche une architecture simple et un parcours utilisateur naturel.",
      "about.method3.title": "3. Développer, tester, améliorer",
      "about.method3.text": "Je construis une première version utile, je la teste, puis j'améliore la logique, le design et la robustesse.",
      "about.edu.title": "Formation",
      "about.edu.text": "Licence MIAGE (Méthodes Informatiques Appliquées à la Gestion des Entreprises) — Université Kofi Annan de Guinée, Conakry — 2023–2026",
      "about.lang.title": "Langues",
      "about.lang.fr": "Français : langue de scolarité",
      "about.lang.en": "Anglais : courant",
      "about.more": "Voir mon parcours détaillé",

      "skills.eyebrow": "Compétences",
      "skills.title": "Ce que j'utilise, et comment",
      "skills.lead": "Uniquement des technologies que j'ai réellement utilisées en projet, avec le projet concerné lorsqu'il est présenté ici. Pas de barres de pourcentage qui exagèrent le niveau.",
      "skills.level.used": "utilisé en projet",
      "skills.level.learning": "en apprentissage",
      "skills.g1.title": "Interface et expérience utilisateur",
      "skills.g1.text": "Pour construire des interfaces lisibles, adaptées au mobile et faciles à utiliser.",
      "skills.g2.title": "Back-end et logique métier",
      "skills.g2.text": "Pour gérer les données, coordonner les actions et appliquer les règles métier.",
      "skills.g3.title": "Données et modélisation",
      "skills.g3.text": "Pour concevoir des bases de données cohérentes, de l'analyse Merise jusqu'aux tables.",
      "skills.g4.title": "Outils, tests et déploiement",
      "skills.g4.text": "Pour versionner le code, tester, puis mettre en ligne proprement.",

      "experience.eyebrow": "Parcours",
      "experience.title": "Expérience et formation",
      "journey.kind.job": "Emploi",
      "journey.kind.freelance": "Indépendant",
      "experience.work.title": "Expérience professionnelle",
      "experience.sawa.date": "Octobre 2026 – aujourd'hui",
      "experience.sawa.title": "Développeur — Sawa Mind Group",
      "experience.sawa.place": "Conakry, Guinée",
      "experience.sawa.li1": "Création et mise en ligne du site de l'entreprise (sawa-mindgroup.com).",
      "experience.sawa.li2": "Analyse des processus métier de l'entreprise et développement de la plateforme Super App, en tant que seul développeur.",
      "experience.clients.date": "Depuis 2023",
      "experience.clients.title": "Projets web pour des clients, en indépendant",
      "experience.clients.place": "Conakry, Guinée",
      "experience.clients.li1": "SamiSpa : site de réservation en ligne pour un spa.",
      "experience.clients.li2": "Amore Mio : site d'un glacier artisanal (en cours de finalisation).",
      "experience.edu.title": "Formation",
      "experience.miage.date": "2023 – 2026",
      "experience.miage.title": "Licence MIAGE (Méthodes Informatiques Appliquées à la Gestion des Entreprises)",
      "experience.miage.place": "Université Kofi Annan de Guinée, Conakry",
      "experience.miage.li1": "Projet Casa : chef d'équipe (6 étudiants), analyse Merise et développement de la majeure partie de l'application.",
      "experience.miage.li2": "Inter-Département UKAG : chef de projet et principal développeur de la plateforme de la compétition sportive inter-départements de l'université (équipe de 3).",
      "experience.lang.title": "Langues",

      "projects.eyebrow": "Projets",
      "projects.title": "Projets réalisés et en cours",
      "projects.lead": "Applications web, plateformes métier et sites réalisés en entreprise, pour des clients et à l'université. Chaque fiche indique l'état réel du projet et mon rôle.",
      "projects.filter.label": "Filtrer les projets",

      "contact.eyebrow": "Contact",
      "contact.title": "Me contacter",
      "contact.lead": "Pour un projet, une opportunité ou une question, vous pouvez m'écrire par e-mail, m'appeler ou m'envoyer un message WhatsApp.",
      "contact.whatsapp.title": "Un message rapide ?",
      "contact.whatsapp.text": "Envoyez-moi un message WhatsApp déjà préparé pour démarrer la conversation.",
      "contact.whatsapp.btn": "Discuter sur WhatsApp",
      "contact.info.location": "Localisation",
      "contact.info.location.value": "Conakry, Guinée",
      "contact.info.email": "E-mail",
      "contact.info.phone": "Téléphone",
      "contact.form.name": "Nom complet",
      "contact.form.email": "Adresse e-mail",
      "contact.form.message": "Message",
      "contact.form.required": "Ce champ est obligatoire.",
      "contact.form.submit": "Envoyer le message",
      "contact.form.status": "✓ Votre logiciel de messagerie va s'ouvrir pour envoyer le message.",

      "footer.rights": "Tous droits réservés.",
      "footer.built": "Conçu et développé par Alpha Moussa Sow.",
      "footer.cta.eyebrow": "Contact",
      "footer.cta.title": "Un projet, une idée, une opportunité ?",
      "footer.cta.text": "Écrivez-moi par e-mail, appelez-moi ou envoyez un message WhatsApp.",
      "footer.cta.btn": "Discutons-en",
      "footer.tagline": "Développeur web et systèmes d'information. Licence MIAGE, développeur chez Sawa Mind Group.",
      "footer.status": "Basé à Conakry, Guinée",
      "footer.col.nav": "Navigation",
      "footer.col.contact": "Contact",
      "footer.col.code": "Code",
      "footer.form": "Formulaire de contact",
      "footer.top": "Retour en haut ↑",
    },

    en: {
      "meta.home.title": "Alpha Moussa Sow — Web & Information Systems Developer",
      "meta.about.title": "About and skills — Alpha Moussa Sow",
      "meta.skills.title": "Skills — Alpha Moussa Sow",
      "meta.experience.title": "Experience — Alpha Moussa Sow",
      "meta.projects.title": "Projects — Alpha Moussa Sow",
      "meta.contact.title": "Contact — Alpha Moussa Sow",

      "a11y.skip": "Skip to content",
      "nav.main.label": "Main navigation",
      "nav.mobile.label": "Mobile navigation",
      "nav.footer.label": "Footer links",
      "lang.label": "Language",
      "nav.home": "Home",
      "nav.about": "About",
      "nav.skills": "Skills",
      "nav.experience": "Experience",
      "nav.projects": "Projects",
      "nav.contact": "Contact",

      "hero.eyebrow": "Portfolio — Alpha Moussa Sow",
      "hero.title": "Web & information systems developer with a MIAGE background",
      "hero.lead": "Developer at Sawa Mind Group in Conakry, I build web applications, business platforms and websites. I analyse the processes first, then develop the tool that fits them.",
      "hero.cta.projects": "View projects",
      "hero.cta.contact": "Get in touch",

      "marquee.label": "Technologies I use",

      "home.work.eyebrow": "What I do",
      "home.work.title": "What I build",
      "home.card1.eyebrow": "Interface",
      "home.card1.title": "Clear, useful interfaces",
      "home.card1.text": "I design readable, fast, mobile-friendly pages that balance good looks and clarity.",
      "home.card2.eyebrow": "Back-end",
      "home.card2.title": "Business logic",
      "home.card2.text": "I build the features an organisation needs: management, booking, orders, roles and tracking.",
      "home.card3.eyebrow": "Data",
      "home.card3.title": "Reliable data",
      "home.card3.text": "I structure information so it is clear, usable and consistent across screens and processes.",
      "home.card4.eyebrow": "Approach",
      "home.card4.title": "Solving a real need",
      "home.card4.text": "I start by understanding the problem, then pick the simplest, most durable and useful solution for the user.",
      "home.card4.stat": "MIAGE Bachelor's · Developer at Sawa Mind Group",
      "home.skills.link": "See all my skills",
      "home.featured.eyebrow": "Projects",
      "home.featured.title": "Featured projects",
      "home.featured.more": "View all projects",
      "home.cta.title": "A project or a question?",
      "home.cta.text": "Reach me by email, phone or WhatsApp.",
      "home.cta.btn": "Get in touch",

      "project.role": "My role",
      "project.visit": "Visit site",
      "project.details": "View details",

      "about.eyebrow": "About",
      "about.title": "Who I am",
      "about.lead": "Web and information systems developer in Conakry: my background, how I work and the technologies I actually use.",
      "about.card.role": "Developer — Sawa Mind Group",
      "about.card.edu": "MIAGE Bachelor's degree — Université Kofi Annan de Guinée, 2023–2026",
      "about.card.lang": "French (language of education), English (fluent)",
      "about.card.base": "Based in",
      "about.panel.eyebrow": "Introduction",
      "about.panel.title": "I build useful, simple and well-thought-out digital solutions.",
      "about.p1": "I am Alpha Moussa Sow, a web and information systems developer. I completed a MIAGE Bachelor's degree (Computer Methods Applied to Business Management) at Université Kofi Annan de Guinée from 2023 to 2026 — a programme combining software development, management and information systems.",
      "about.p2": "Since October 2026, I have been a developer at Sawa Mind Group in Conakry. I built and launched the company website, and I am developing the Super App platform after analysing the company's business processes.",
      "about.p3": "I also use AI-assisted development tools, as a complement to a solid understanding of the code and a clear project approach.",
      "about.quote": "“I would rather ship a useful, well-built solution than a heavy, pointless interface.”",
      "about.avatar.alt": "Portrait of Alpha Moussa Sow",
      "about.method.eyebrow": "Method",
      "about.method.title": "How I work",
      "about.method1.title": "1. Understand the need",
      "about.method1.text": "I identify the real problem, the goal of the solution and its value for the end user.",
      "about.method2.title": "2. Design simply",
      "about.method2.text": "I model the data and processes (Merise), then aim for a simple architecture and a natural user journey.",
      "about.method3.title": "3. Build, test, improve",
      "about.method3.text": "I build a first useful version, test it, then improve the logic, design and robustness.",
      "about.edu.title": "Education",
      "about.edu.text": "MIAGE Bachelor's degree (Computer Methods Applied to Business Management) — Université Kofi Annan de Guinée, Conakry — 2023–2026",
      "about.lang.title": "Languages",
      "about.lang.fr": "French: language of education",
      "about.lang.en": "English: fluent",
      "about.more": "See my detailed background",

      "skills.eyebrow": "Skills",
      "skills.title": "What I use, and how",
      "skills.lead": "Only technologies I have actually used in projects, with the project named when it is shown on this site. No percentage bars overstating proficiency.",
      "skills.level.used": "used in project",
      "skills.level.learning": "learning",
      "skills.g1.title": "Interface & UX",
      "skills.g1.text": "To build readable, mobile-friendly, easy-to-use interfaces.",
      "skills.g2.title": "Back-end & business logic",
      "skills.g2.text": "To manage data, coordinate actions and apply business rules.",
      "skills.g3.title": "Data & modelling",
      "skills.g3.text": "To design consistent databases, from Merise analysis down to the tables.",
      "skills.g4.title": "Tools, testing & deployment",
      "skills.g4.text": "To version the code, test it, then deploy it cleanly.",

      "experience.eyebrow": "Experience",
      "experience.title": "Experience and education",
      "journey.kind.job": "Employment",
      "journey.kind.freelance": "Freelance",
      "experience.work.title": "Work experience",
      "experience.sawa.date": "October 2026 – present",
      "experience.sawa.title": "Developer — Sawa Mind Group",
      "experience.sawa.place": "Conakry, Guinea",
      "experience.sawa.li1": "Built and launched the company website (sawa-mindgroup.com).",
      "experience.sawa.li2": "Analysed the company's business processes and am developing the Super App platform as the sole developer.",
      "experience.clients.date": "Since 2023",
      "experience.clients.title": "Web projects for clients, independently",
      "experience.clients.place": "Conakry, Guinea",
      "experience.clients.li1": "SamiSpa: online booking website for a spa.",
      "experience.clients.li2": "Amore Mio: website for an artisanal ice-cream shop (being finalised).",
      "experience.edu.title": "Education",
      "experience.miage.date": "2023 – 2026",
      "experience.miage.title": "MIAGE Bachelor's degree (Computer Methods Applied to Business Management)",
      "experience.miage.place": "Université Kofi Annan de Guinée, Conakry",
      "experience.miage.li1": "Casa project: team lead (6 students), Merise analysis and development of most of the application.",
      "experience.miage.li2": "UKAG Inter-Department Competition: project lead and main developer of the platform for the university's inter-department sports competition (team of 3).",
      "experience.lang.title": "Languages",

      "projects.eyebrow": "Projects",
      "projects.title": "Completed and ongoing projects",
      "projects.lead": "Web applications, business platforms and websites built at work, for clients and at university. Each card shows the project's real status and my role.",
      "projects.filter.label": "Filter projects",

      "contact.eyebrow": "Contact",
      "contact.title": "Get in touch",
      "contact.lead": "For a project, an opportunity or a question, you can email me, call me or send me a WhatsApp message.",
      "contact.whatsapp.title": "A quick message?",
      "contact.whatsapp.text": "Send me a pre-filled WhatsApp message to start the conversation.",
      "contact.whatsapp.btn": "Chat on WhatsApp",
      "contact.info.location": "Location",
      "contact.info.location.value": "Conakry, Guinea",
      "contact.info.email": "Email",
      "contact.info.phone": "Phone",
      "contact.form.name": "Full name",
      "contact.form.email": "Email address",
      "contact.form.message": "Message",
      "contact.form.required": "This field is required.",
      "contact.form.submit": "Send message",
      "contact.form.status": "✓ Your email app will open so you can send the message.",

      "footer.rights": "All rights reserved.",
      "footer.built": "Designed and built by Alpha Moussa Sow.",
      "footer.cta.eyebrow": "Contact",
      "footer.cta.title": "A project, an idea, an opportunity?",
      "footer.cta.text": "Write to me by e-mail, call me or send a WhatsApp message.",
      "footer.cta.btn": "Let's talk",
      "footer.tagline": "Web and information systems developer. MIAGE Bachelor's degree, developer at Sawa Mind Group.",
      "footer.status": "Based in Conakry, Guinea",
      "footer.col.nav": "Navigation",
      "footer.col.contact": "Contact",
      "footer.col.code": "Code",
      "footer.form": "Contact form",
      "footer.top": "Back to top ↑",
    },
  };

  function getLang() {
    try {
      const stored = localStorage.getItem(STORAGE_KEY);
      return dict[stored] ? stored : "fr";
    } catch (error) {
      return "fr";
    }
  }

  function t(key) {
    const lang = getLang();
    return dict[lang]?.[key] ?? dict.fr[key] ?? key;
  }

  function apply(lang) {
    const selected = dict[lang] ? lang : "fr";
    document.documentElement.setAttribute("lang", selected);

    document.querySelectorAll("[data-i18n]").forEach((el) => {
      const key = el.getAttribute("data-i18n");
      const val = dict[selected]?.[key];
      if (val === undefined) return;
      if (el.tagName === "TITLE") {
        document.title = val;
      } else {
        el.innerHTML = val;
      }
    });

    document.querySelectorAll("[data-i18n-attr]").forEach((el) => {
      const pairs = (el.getAttribute("data-i18n-attr") || "").split(";").filter(Boolean);
      pairs.forEach((pair) => {
        const [attr, key] = pair.split(":").map((s) => s.trim());
        const val = dict[selected]?.[key];
        if (attr && val !== undefined) el.setAttribute(attr, val);
      });
    });

    document.querySelectorAll(".lang-toggle").forEach((toggle) => {
      toggle.setAttribute("data-lang", selected);
      toggle.querySelectorAll(".lang-opt").forEach((btn) => {
        const isActive = btn.getAttribute("data-val") === selected;
        btn.setAttribute("aria-pressed", String(isActive));
        btn.classList.toggle("is-active", isActive);
      });
    });
  }

  function setLang(lang) {
    const next = dict[lang] ? lang : "fr";
    try {
      localStorage.setItem(STORAGE_KEY, next);
    } catch (error) {
      // Ignore localStorage failures gracefully.
    }
    apply(next);
  }

  function bindLangButtons() {
    document.querySelectorAll(".lang-toggle .lang-opt").forEach((btn) => {
      btn.onclick = () => setLang(btn.getAttribute("data-val"));
    });
  }

  function init() {
    apply(getLang());
    bindLangButtons();
  }

  return { init, setLang, getLang, apply, bindLangButtons, t, dict };
})();

window.SAMI18N = SAMI18N;
// Apply the stored language as early as possible to limit the FR → EN flash.
document.documentElement.setAttribute("lang", SAMI18N.getLang());
document.addEventListener("DOMContentLoaded", SAMI18N.init);
// Header/footer are injected later: translate them too.
document.addEventListener("components:loaded", SAMI18N.init);
