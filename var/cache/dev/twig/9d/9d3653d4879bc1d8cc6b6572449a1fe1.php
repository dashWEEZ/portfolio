<?php

use Twig\Environment;
use Twig\Error\LoaderError;
use Twig\Error\RuntimeError;
use Twig\Extension\CoreExtension;
use Twig\Extension\SandboxExtension;
use Twig\MacroNamespace;
use Twig\Markup;
use Twig\Sandbox\SecurityError;
use Twig\Sandbox\SecurityNotAllowedTagError;
use Twig\Sandbox\SecurityNotAllowedFilterError;
use Twig\Sandbox\SecurityNotAllowedFunctionError;
use Twig\Sandbox\SecurityNotAllowedTestError;
use Twig\Source;
use Twig\Template;
use Twig\TemplateWrapper;

/* portail/portfolio.html.twig */
class __TwigTemplate_a06955fce69dc4d50631497060cbf311 extends Template
{
    private Source $source;
    /**
     * @var array<string, MacroNamespace>
     */
    private array $macros = [];
    private \Twig\Runtime\EscaperRuntime $escaper;

    public function __construct(Environment $env)
    {
        parent::__construct($env);

        $this->source = $this->getSourceContext();

        $this->escaper = $env->getRuntime('Twig\Runtime\EscaperRuntime');

        $this->blocks = [
            'title' => [$this, 'block_title'],
            'body' => [$this, 'block_body'],
        ];
    }

    protected function doGetParent(array $context): bool|string|Template|TemplateWrapper
    {
        // line 1
        return $this->parent ??= $this->load("base.html.twig", 1);
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "portail/portfolio.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "portail/portfolio.html.twig"));

        $this->parent = $this->load("base.html.twig", 1);
        yield from $this->parent->unwrap()->yield($context, array_merge($this->blocks, $blocks));
        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

    }

    // line 3
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_title(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "title"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "title"));

        yield "Portfolio – Maël Buffin";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        return; yield;
    }

    // line 5
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_body(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "body"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "body"));

        // line 6
        yield "<div class=\"container py-5\" style=\"max-width: 980px;\">

    <header class=\"mb-5 pb-4 border-bottom border-secondary border-opacity-25\">
        <p class=\"small text-secondary text-uppercase mb-1\" style=\"letter-spacing: 0.06em;\">
            BUT Réseaux &amp; Télécommunications · 1<sup>re</sup> année
        </p>
        <h1 class=\"fw-bold mb-2\">Portfolio d\x27apprentissage</h1>
        <p class=\"text-secondary mb-0\">
            Trois apprentissages critiques illustrant ma progression en <strong>RT1</strong>, <strong>RT2</strong> et <strong>RT3</strong> à partir de TP et SAÉ.
        </p>
    </header>

    ";
        // line 19
        yield "    ";
        // line 20
        yield "    ";
        // line 21
        yield "    <section class=\"py-4 mb-4 border-bottom border-secondary border-opacity-25\">
        <div class=\"d-flex flex-wrap justify-content-between align-items-baseline gap-2 mb-3\">
            <div>
                <p class=\"small text-secondary text-uppercase mb-1\">Compétence RT1 · Administrer</p>
                <h2 class=\"h5 fw-bold text-light mb-0\">AC11.06 — Installer un poste client et expliquer la procédure</h2>
            </div>
            <span class=\"small text-secondary\">Ressource R1.08</span>
        </div>

        <div class=\"row g-4 align-items-center\">
            <div class=\"col-lg-7\">
                <p class=\"small text-secondary mb-3\">
                    En TP de <strong>R1.08 (Bases des systèmes d\x27exploitation)</strong>, j\x27ai installé et configuré un poste client Linux (Ubuntu) sous <strong>VirtualBox</strong> :
                </p>
                <ul class=\"small text-secondary mb-3\">
                    <li><strong>Paramétrage VM :</strong> CPU, RAM, disque virtuel et interface réseau.</li>
                    <li><strong>Installation :</strong> image ISO Ubuntu, langue, clavier, partitionnement et compte utilisateur.</li>
                    <li><strong>Vérification :</strong> démarrage graphique et accès au shell (<code>mael@mael-VirtualBox</code>).</li>
                </ul>
                <p class=\"small text-secondary mb-0\">
                    <strong class=\"text-light\">Bilan (2/4) :</strong> une mise en place guidée qui m\x27a permis de bien saisir le lien entre matériel virtualisé et OS pour les TP réseaux suivants.
                </p>
            </div>

            <div class=\"col-lg-5\">
                <img src=\"";
        // line 46
        yield (string) $this->escaper->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("images/preuves/ac11-06-vm.png"), "html", null, true);
        yield "\"
                     alt=\"Poste client Ubuntu opérationnel sous VirtualBox\"
                     class=\"img-fluid rounded w-100 border border-secondary border-opacity-25 mb-2\"
                     style=\"max-height: 210px; object-fit: cover;\">
                <p class=\"small text-secondary mb-0\">
                    Poste client Ubuntu démarré sous VirtualBox avec terminal actif.
                </p>
            </div>
        </div>
    </section>

    ";
        // line 58
        yield "    ";
        // line 59
        yield "    ";
        // line 60
        yield "    <section class=\"py-4 mb-4 border-bottom border-secondary border-opacity-25\">
        <div class=\"d-flex flex-wrap justify-content-between align-items-baseline gap-2 mb-3\">
            <div>
                <p class=\"small text-secondary text-uppercase mb-1\">Compétence RT2 · Connecter</p>
                <h2 class=\"h5 fw-bold text-light mb-0\">AC12.05 — Communiquer avec un tiers et adapter son discours</h2>
            </div>
            <span class=\"small text-secondary\">SAÉ 1.03</span>
        </div>

        <div class=\"row g-4 align-items-center\">
            <div class=\"col-lg-7\">
                <p class=\"small text-secondary mb-3\">
                    Pour la <strong>SAÉ 1.03</strong>, nous avons chiffré la rénovation du réseau passif de la salle <strong>G007</strong> sur catalogue <strong>Legrand</strong> (baie, noyaux RJ45 Cat. 6, panneaux de brassage, blocs bureau, goulottes et câblage).
                </p>
                <ul class=\"small text-secondary mb-3\">
                    <li><strong>Devis :</strong> justification des références, quantités et marges pour le client.</li>
                    <li><strong>Oral :</strong> présentation devant M. Christophe Heyraud en adaptant le niveau technique au budget.</li>
                </ul>
                <p class=\"small text-secondary mb-0\">
                    <strong class=\"text-light\">Bilan (3/4) :</strong> expliquer clairement le pourquoi d\x27un choix technique compte autant que le choix lui-même ; retour positif sur l\x27oral.
                </p>
            </div>

            <div class=\"col-lg-5\">
                <img src=\"";
        // line 84
        yield (string) $this->escaper->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("images/preuves/ac12-05-devis.png"), "html", null, true);
        yield "\"
                     alt=\"Devis chiffré et justifié pour la salle G007\"
                     class=\"img-fluid rounded w-100 border border-secondary border-opacity-25 mb-2\"
                     style=\"max-height: 210px; object-fit: cover;\">
                <p class=\"small text-secondary mb-0\">
                    Extrait du devis détaillé (références Legrand, montants et justification).
                </p>
            </div>
        </div>
    </section>

    ";
        // line 96
        yield "    ";
        // line 97
        yield "    ";
        // line 98
        yield "    <section class=\"pt-4\">
        <div class=\"d-flex flex-wrap justify-content-between align-items-baseline gap-2 mb-3\">
            <div>
                <p class=\"small text-secondary text-uppercase mb-1\">Compétence RT3 · Programmer</p>
                <h2 class=\"h5 fw-bold text-light mb-0\">AC13.04 — Connaître l\x27architecture et les technologies d\x27un site Web</h2>
            </div>
            <span class=\"small text-secondary\">R1.09 &amp; SAÉ 1.04</span>
        </div>

        <p class=\"small text-secondary mb-3\">
            Démarré en <strong>R1.09</strong> puis développé en <strong>SAÉ 1.04</strong>, ce portfolio tourne sous <strong>Symfony</strong> :
        </p>
        <ul class=\"small text-secondary mb-3\">
            <li><strong>PHP / Contrôleur :</strong> <code>public/index.php</code> envoie la requête au <code>PortailController</code> (routes <code>#[Route]</code>, gestion des formulaires et écriture CSV).</li>
            <li><strong>Twig :</strong> gabarit commun <code>base.html.twig</code> étendu par chaque page via <code>";
        // line 112
        yield "{% block body %}";
        yield "</code>.</li>
            <li><strong>Style :</strong> base Bootstrap ajustée avec une feuille CSS dédiée.</li>
        </ul>
        <p class=\"small text-secondary mb-4\">
            <strong class=\"text-light\">Bilan (3/4) :</strong> moins à l\x27aise au début sur le web, construire ce site étape par étape m\x27a aidé à relier requêtes HTTP, vues et style.
        </p>

        <div class=\"row g-3\">
            <div class=\"col-md-4\">
                <img src=\"";
        // line 121
        yield (string) $this->escaper->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("images/preuves/ac13-04-etape1.png"), "html", null, true);
        yield "\"
                     alt=\"Étape 1 - Serveur PHP et premières routes Symfony\"
                     class=\"img-fluid rounded w-100 border border-secondary border-opacity-25 mb-2\"
                     style=\"height: 150px; object-fit: cover;\">
                <p class=\"small text-secondary mb-0\">
                    <strong class=\"text-light\">1. Socle :</strong> serveur PHP intégré et premières routes.
                </p>
            </div>
            <div class=\"col-md-4\">
                <img src=\"";
        // line 130
        yield (string) $this->escaper->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("images/preuves/ac13-04-etape2.png"), "html", null, true);
        yield "\"
                     alt=\"Étape 2 - Pages reliées par une navbar\"
                     class=\"img-fluid rounded w-100 border border-secondary border-opacity-25 mb-2\"
                     style=\"height: 150px; object-fit: cover;\">
                <p class=\"small text-secondary mb-0\">
                    <strong class=\"text-light\">2. Navigation :</strong> pages liées avec la barre de navigation.
                </p>
            </div>
            <div class=\"col-md-4\">
                <img src=\"";
        // line 139
        yield (string) $this->escaper->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("images/preuves/ac13-04-etape3.png"), "html", null, true);
        yield "\"
                     alt=\"Étape 3 - CSS custom sur chaque page\"
                     class=\"img-fluid rounded w-100 border border-secondary border-opacity-25 mb-2\"
                     style=\"height: 150px; object-fit: cover;\">
                <p class=\"small text-secondary mb-0\">
                    <strong class=\"text-light\">3. Style :</strong> feuille CSS appliquée sur l\x27ensemble du site.
                </p>
            </div>
        </div>
    </section>

</div>
";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        return; yield;
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "portail/portfolio.html.twig";
    }

    /**
     * @codeCoverageIgnore
     */
    public function isTraitable(): bool
    {
        return false;
    }

    /**
     * @codeCoverageIgnore
     */
    public function getDefaultEscapeStrategy(): string|false
    {
        return "html";
    }

    /**
     * @codeCoverageIgnore
     */
    public function getDebugInfo(): array
    {
        return array (  264 => 139,  252 => 130,  240 => 121,  228 => 112,  212 => 98,  210 => 97,  208 => 96,  194 => 84,  168 => 60,  166 => 59,  164 => 58,  150 => 46,  123 => 21,  121 => 20,  119 => 19,  105 => 6,  92 => 5,  69 => 3,  46 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends \x27base.html.twig\x27 %}

{% block title %}Portfolio – Maël Buffin{% endblock %}

{% block body %}
<div class=\"container py-5\" style=\"max-width: 980px;\">

    <header class=\"mb-5 pb-4 border-bottom border-secondary border-opacity-25\">
        <p class=\"small text-secondary text-uppercase mb-1\" style=\"letter-spacing: 0.06em;\">
            BUT Réseaux &amp; Télécommunications · 1<sup>re</sup> année
        </p>
        <h1 class=\"fw-bold mb-2\">Portfolio d\x27apprentissage</h1>
        <p class=\"text-secondary mb-0\">
            Trois apprentissages critiques illustrant ma progression en <strong>RT1</strong>, <strong>RT2</strong> et <strong>RT3</strong> à partir de TP et SAÉ.
        </p>
    </header>

    {# ===================================================================== #}
    {# RT1 - ADMINISTRER (AC11.06)                                           #}
    {# ===================================================================== #}
    <section class=\"py-4 mb-4 border-bottom border-secondary border-opacity-25\">
        <div class=\"d-flex flex-wrap justify-content-between align-items-baseline gap-2 mb-3\">
            <div>
                <p class=\"small text-secondary text-uppercase mb-1\">Compétence RT1 · Administrer</p>
                <h2 class=\"h5 fw-bold text-light mb-0\">AC11.06 — Installer un poste client et expliquer la procédure</h2>
            </div>
            <span class=\"small text-secondary\">Ressource R1.08</span>
        </div>

        <div class=\"row g-4 align-items-center\">
            <div class=\"col-lg-7\">
                <p class=\"small text-secondary mb-3\">
                    En TP de <strong>R1.08 (Bases des systèmes d\x27exploitation)</strong>, j\x27ai installé et configuré un poste client Linux (Ubuntu) sous <strong>VirtualBox</strong> :
                </p>
                <ul class=\"small text-secondary mb-3\">
                    <li><strong>Paramétrage VM :</strong> CPU, RAM, disque virtuel et interface réseau.</li>
                    <li><strong>Installation :</strong> image ISO Ubuntu, langue, clavier, partitionnement et compte utilisateur.</li>
                    <li><strong>Vérification :</strong> démarrage graphique et accès au shell (<code>mael@mael-VirtualBox</code>).</li>
                </ul>
                <p class=\"small text-secondary mb-0\">
                    <strong class=\"text-light\">Bilan (2/4) :</strong> une mise en place guidée qui m\x27a permis de bien saisir le lien entre matériel virtualisé et OS pour les TP réseaux suivants.
                </p>
            </div>

            <div class=\"col-lg-5\">
                <img src=\"{{ asset(\x27images/preuves/ac11-06-vm.png\x27) }}\"
                     alt=\"Poste client Ubuntu opérationnel sous VirtualBox\"
                     class=\"img-fluid rounded w-100 border border-secondary border-opacity-25 mb-2\"
                     style=\"max-height: 210px; object-fit: cover;\">
                <p class=\"small text-secondary mb-0\">
                    Poste client Ubuntu démarré sous VirtualBox avec terminal actif.
                </p>
            </div>
        </div>
    </section>

    {# ===================================================================== #}
    {# RT2 - CONNECTER (AC12.05)                                             #}
    {# ===================================================================== #}
    <section class=\"py-4 mb-4 border-bottom border-secondary border-opacity-25\">
        <div class=\"d-flex flex-wrap justify-content-between align-items-baseline gap-2 mb-3\">
            <div>
                <p class=\"small text-secondary text-uppercase mb-1\">Compétence RT2 · Connecter</p>
                <h2 class=\"h5 fw-bold text-light mb-0\">AC12.05 — Communiquer avec un tiers et adapter son discours</h2>
            </div>
            <span class=\"small text-secondary\">SAÉ 1.03</span>
        </div>

        <div class=\"row g-4 align-items-center\">
            <div class=\"col-lg-7\">
                <p class=\"small text-secondary mb-3\">
                    Pour la <strong>SAÉ 1.03</strong>, nous avons chiffré la rénovation du réseau passif de la salle <strong>G007</strong> sur catalogue <strong>Legrand</strong> (baie, noyaux RJ45 Cat. 6, panneaux de brassage, blocs bureau, goulottes et câblage).
                </p>
                <ul class=\"small text-secondary mb-3\">
                    <li><strong>Devis :</strong> justification des références, quantités et marges pour le client.</li>
                    <li><strong>Oral :</strong> présentation devant M. Christophe Heyraud en adaptant le niveau technique au budget.</li>
                </ul>
                <p class=\"small text-secondary mb-0\">
                    <strong class=\"text-light\">Bilan (3/4) :</strong> expliquer clairement le pourquoi d\x27un choix technique compte autant que le choix lui-même ; retour positif sur l\x27oral.
                </p>
            </div>

            <div class=\"col-lg-5\">
                <img src=\"{{ asset(\x27images/preuves/ac12-05-devis.png\x27) }}\"
                     alt=\"Devis chiffré et justifié pour la salle G007\"
                     class=\"img-fluid rounded w-100 border border-secondary border-opacity-25 mb-2\"
                     style=\"max-height: 210px; object-fit: cover;\">
                <p class=\"small text-secondary mb-0\">
                    Extrait du devis détaillé (références Legrand, montants et justification).
                </p>
            </div>
        </div>
    </section>

    {# ===================================================================== #}
    {# RT3 - PROGRAMMER (AC13.04)                                            #}
    {# ===================================================================== #}
    <section class=\"pt-4\">
        <div class=\"d-flex flex-wrap justify-content-between align-items-baseline gap-2 mb-3\">
            <div>
                <p class=\"small text-secondary text-uppercase mb-1\">Compétence RT3 · Programmer</p>
                <h2 class=\"h5 fw-bold text-light mb-0\">AC13.04 — Connaître l\x27architecture et les technologies d\x27un site Web</h2>
            </div>
            <span class=\"small text-secondary\">R1.09 &amp; SAÉ 1.04</span>
        </div>

        <p class=\"small text-secondary mb-3\">
            Démarré en <strong>R1.09</strong> puis développé en <strong>SAÉ 1.04</strong>, ce portfolio tourne sous <strong>Symfony</strong> :
        </p>
        <ul class=\"small text-secondary mb-3\">
            <li><strong>PHP / Contrôleur :</strong> <code>public/index.php</code> envoie la requête au <code>PortailController</code> (routes <code>#[Route]</code>, gestion des formulaires et écriture CSV).</li>
            <li><strong>Twig :</strong> gabarit commun <code>base.html.twig</code> étendu par chaque page via <code>{% verbatim %}{% block body %}{% endverbatim %}</code>.</li>
            <li><strong>Style :</strong> base Bootstrap ajustée avec une feuille CSS dédiée.</li>
        </ul>
        <p class=\"small text-secondary mb-4\">
            <strong class=\"text-light\">Bilan (3/4) :</strong> moins à l\x27aise au début sur le web, construire ce site étape par étape m\x27a aidé à relier requêtes HTTP, vues et style.
        </p>

        <div class=\"row g-3\">
            <div class=\"col-md-4\">
                <img src=\"{{ asset(\x27images/preuves/ac13-04-etape1.png\x27) }}\"
                     alt=\"Étape 1 - Serveur PHP et premières routes Symfony\"
                     class=\"img-fluid rounded w-100 border border-secondary border-opacity-25 mb-2\"
                     style=\"height: 150px; object-fit: cover;\">
                <p class=\"small text-secondary mb-0\">
                    <strong class=\"text-light\">1. Socle :</strong> serveur PHP intégré et premières routes.
                </p>
            </div>
            <div class=\"col-md-4\">
                <img src=\"{{ asset(\x27images/preuves/ac13-04-etape2.png\x27) }}\"
                     alt=\"Étape 2 - Pages reliées par une navbar\"
                     class=\"img-fluid rounded w-100 border border-secondary border-opacity-25 mb-2\"
                     style=\"height: 150px; object-fit: cover;\">
                <p class=\"small text-secondary mb-0\">
                    <strong class=\"text-light\">2. Navigation :</strong> pages liées avec la barre de navigation.
                </p>
            </div>
            <div class=\"col-md-4\">
                <img src=\"{{ asset(\x27images/preuves/ac13-04-etape3.png\x27) }}\"
                     alt=\"Étape 3 - CSS custom sur chaque page\"
                     class=\"img-fluid rounded w-100 border border-secondary border-opacity-25 mb-2\"
                     style=\"height: 150px; object-fit: cover;\">
                <p class=\"small text-secondary mb-0\">
                    <strong class=\"text-light\">3. Style :</strong> feuille CSS appliquée sur l\x27ensemble du site.
                </p>
            </div>
        </div>
    </section>

</div>
{% endblock %}", "portail/portfolio.html.twig", "/workspaces/portfolio/templates/portail/portfolio.html.twig");
    }
}
