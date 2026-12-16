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

/* portail/loisirs.html.twig */
class __TwigTemplate_fd77e3cdc4bfae5df16e2e703d35e7a9 extends Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "portail/loisirs.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "portail/loisirs.html.twig"));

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

        yield "Loisirs – Maël Buffin";
        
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
        yield "<div class=\"container py-5\" style=\"max-width: 960px;\">

    <header class=\"mb-5 pb-4 border-bottom border-secondary border-opacity-25\">
        <h1 class=\"fw-bold mb-2\">Loisirs</h1>
        <p class=\"text-secondary mb-0\">
            Ce qui m\x27occupe en dehors des cours et qui nourrit ma curiosité au quotidien.
        </p>
    </header>

    ";
        // line 16
        yield "    <section class=\"row g-4 align-items-center py-4 border-bottom border-secondary border-opacity-25\">
        <div class=\"col-md-7\">
            <h2 class=\"h5 fw-semibold text-light mb-2\">Économie</h2>
            <p class=\"small text-secondary mb-0\">
                J\x27adore comprendre l\x27économie mondiale pour mieux comprendre le monde : suivre les grands équilibres,
                les marchés et ce qui pousse les acteurs à agir permet de relier l\x27actualité concrète à des mécanismes globaux.
            </p>
        </div>
        <div class=\"col-md-5\">
            <img src=\"";
        // line 25
        yield (string) $this->escaper->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("images/economy_docs.jpg"), "html", null, true);
        yield "\"
                 alt=\"Économie mondiale\"
                 class=\"img-fluid rounded w-100 border border-secondary border-opacity-25\"
                 style=\"height: 170px; object-fit: cover;\">
        </div>
    </section>

    ";
        // line 33
        yield "    <section class=\"row g-4 align-items-center py-4 border-bottom border-secondary border-opacity-25\">
        <div class=\"col-md-5 order-2 order-md-1\">
            <img src=\"";
        // line 35
        yield (string) $this->escaper->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("images/actu.jpg"), "html", null, true);
        yield "\"
                 alt=\"Actualités et documentaires\"
                 class=\"img-fluid rounded w-100 border border-secondary border-opacity-25\"
                 style=\"height: 170px; object-fit: cover;\">
        </div>
        <div class=\"col-md-7 order-1 order-md-2\">
            <h2 class=\"h5 fw-semibold text-light mb-2\">Actualités &amp; documentaires</h2>
            <p class=\"small text-secondary mb-0\">
                J\x27aime m\x27informer sur le monde et je suis très curieux, donc j\x27aime toujours découvrir de nouvelles choses.
                Les documentaires et l\x27actualité sont pour moi un moyen direct d\x27explorer des sujets variés et de renouveler mon regard.
            </p>
        </div>
    </section>

    ";
        // line 50
        yield "    <section class=\"row g-4 align-items-center py-4 border-bottom border-secondary border-opacity-25\">
        <div class=\"col-md-7\">
            <h2 class=\"h5 fw-semibold text-light mb-2\">Jeux vidéo</h2>
            <p class=\"small text-secondary mb-0\">
                J\x27aime les jeux en groupe pour l\x27ambiance, la coordination, l\x27entraide et les moments partagés à plusieurs,
                où l\x27organisation collective et la réactivité font toute la différence.
            </p>
        </div>
        <div class=\"col-md-5\">
            <img src=\"";
        // line 59
        yield (string) $this->escaper->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("images/jeu.png"), "html", null, true);
        yield "\"
                 alt=\"Jeux vidéo en groupe\"
                 class=\"img-fluid rounded w-100 border border-secondary border-opacity-25\"
                 style=\"height: 170px; object-fit: cover;\">
        </div>
    </section>

    ";
        // line 67
        yield "    <section class=\"row g-4 align-items-center py-4 border-bottom border-secondary border-opacity-25\">
        <div class=\"col-md-5 order-2 order-md-1\">
            <img src=\"";
        // line 69
        yield (string) $this->escaper->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("images/chess_strategy.jpg"), "html", null, true);
        yield "\"
                 alt=\"Jeux de stratégie et échecs\"
                 class=\"img-fluid rounded w-100 border border-secondary border-opacity-25\"
                 style=\"height: 170px; object-fit: cover;\">
        </div>
        <div class=\"col-md-7 order-1 order-md-2\">
            <h2 class=\"h5 fw-semibold text-light mb-2\">Jeux de stratégie</h2>
            <p class=\"small text-secondary mb-0\">
                J\x27apprécie les jeux de stratégie comme les échecs ou le poker, où il faut anticiper, gérer l\x27incertitude,
                analyser les probabilités et s\x27adapter aux décisions de l\x27adversaire.
            </p>
        </div>
    </section>

    ";
        // line 84
        yield "    <section class=\"row g-4 align-items-center py-4 border-bottom border-secondary border-opacity-25\">
        <div class=\"col-md-7\">
            <h2 class=\"h5 fw-semibold text-light mb-2\">Computer Science &amp; Réseaux</h2>
            <p class=\"small text-secondary mb-0\">
                En dehors de ce qu\x27on voit en cours, j\x27aime me renseigner et découvrir de nouvelles choses sur l\x27informatique :
                explorer de nouveaux outils, comprendre comment fonctionnent les systèmes et les réseaux et suivre ce qui se fait de nouveau.
            </p>
        </div>
        <div class=\"col-md-5\">
            <img src=\"";
        // line 93
        yield (string) $this->escaper->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("images/tech_network.jpg"), "html", null, true);
        yield "\"
                 alt=\"Computer Science et Réseaux\"
                 class=\"img-fluid rounded w-100 border border-secondary border-opacity-25\"
                 style=\"height: 170px; object-fit: cover;\">
        </div>
    </section>

    ";
        // line 101
        yield "    <section class=\"row g-4 align-items-center pt-4\">
        <div class=\"col-md-5 order-2 order-md-1\">
            <img src=\"";
        // line 103
        yield (string) $this->escaper->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("images/OIP.jpg"), "html", null, true);
        yield "\"
                 alt=\"Vulgarisation scientifique et sciences sociales\"
                 class=\"img-fluid rounded w-100 border border-secondary border-opacity-25\"
                 style=\"height: 170px; object-fit: cover;\">
        </div>
        <div class=\"col-md-7 order-1 order-md-2\">
            <h2 class=\"h5 fw-semibold text-light mb-2\">Vulgarisation scientifique &amp; sciences sociales</h2>
            <p class=\"small text-secondary mb-0\">
                J\x27ai toujours aimé découvrir comment fonctionne notre monde, aussi bien sur le plan scientifique que sur
                les comportements humains, la société et l\x27organisation collective. La vulgarisation rend ces sujets accessibles
                et passionnants à explorer.
            </p>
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
        return "portail/loisirs.html.twig";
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
        return array (  225 => 103,  221 => 101,  211 => 93,  200 => 84,  183 => 69,  179 => 67,  169 => 59,  158 => 50,  141 => 35,  137 => 33,  127 => 25,  116 => 16,  105 => 6,  92 => 5,  69 => 3,  46 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends \x27base.html.twig\x27 %}

{% block title %}Loisirs – Maël Buffin{% endblock %}

{% block body %}
<div class=\"container py-5\" style=\"max-width: 960px;\">

    <header class=\"mb-5 pb-4 border-bottom border-secondary border-opacity-25\">
        <h1 class=\"fw-bold mb-2\">Loisirs</h1>
        <p class=\"text-secondary mb-0\">
            Ce qui m\x27occupe en dehors des cours et qui nourrit ma curiosité au quotidien.
        </p>
    </header>

    {# 1. Économie : image à droite #}
    <section class=\"row g-4 align-items-center py-4 border-bottom border-secondary border-opacity-25\">
        <div class=\"col-md-7\">
            <h2 class=\"h5 fw-semibold text-light mb-2\">Économie</h2>
            <p class=\"small text-secondary mb-0\">
                J\x27adore comprendre l\x27économie mondiale pour mieux comprendre le monde : suivre les grands équilibres,
                les marchés et ce qui pousse les acteurs à agir permet de relier l\x27actualité concrète à des mécanismes globaux.
            </p>
        </div>
        <div class=\"col-md-5\">
            <img src=\"{{ asset(\x27images/economy_docs.jpg\x27) }}\"
                 alt=\"Économie mondiale\"
                 class=\"img-fluid rounded w-100 border border-secondary border-opacity-25\"
                 style=\"height: 170px; object-fit: cover;\">
        </div>
    </section>

    {# 2. Actualités & documentaires : image à gauche #}
    <section class=\"row g-4 align-items-center py-4 border-bottom border-secondary border-opacity-25\">
        <div class=\"col-md-5 order-2 order-md-1\">
            <img src=\"{{ asset(\x27images/actu.jpg\x27) }}\"
                 alt=\"Actualités et documentaires\"
                 class=\"img-fluid rounded w-100 border border-secondary border-opacity-25\"
                 style=\"height: 170px; object-fit: cover;\">
        </div>
        <div class=\"col-md-7 order-1 order-md-2\">
            <h2 class=\"h5 fw-semibold text-light mb-2\">Actualités &amp; documentaires</h2>
            <p class=\"small text-secondary mb-0\">
                J\x27aime m\x27informer sur le monde et je suis très curieux, donc j\x27aime toujours découvrir de nouvelles choses.
                Les documentaires et l\x27actualité sont pour moi un moyen direct d\x27explorer des sujets variés et de renouveler mon regard.
            </p>
        </div>
    </section>

    {# 3. Jeux vidéo : image à droite #}
    <section class=\"row g-4 align-items-center py-4 border-bottom border-secondary border-opacity-25\">
        <div class=\"col-md-7\">
            <h2 class=\"h5 fw-semibold text-light mb-2\">Jeux vidéo</h2>
            <p class=\"small text-secondary mb-0\">
                J\x27aime les jeux en groupe pour l\x27ambiance, la coordination, l\x27entraide et les moments partagés à plusieurs,
                où l\x27organisation collective et la réactivité font toute la différence.
            </p>
        </div>
        <div class=\"col-md-5\">
            <img src=\"{{ asset(\x27images/jeu.png\x27) }}\"
                 alt=\"Jeux vidéo en groupe\"
                 class=\"img-fluid rounded w-100 border border-secondary border-opacity-25\"
                 style=\"height: 170px; object-fit: cover;\">
        </div>
    </section>

    {# 4. Jeux de stratégie : image à gauche #}
    <section class=\"row g-4 align-items-center py-4 border-bottom border-secondary border-opacity-25\">
        <div class=\"col-md-5 order-2 order-md-1\">
            <img src=\"{{ asset(\x27images/chess_strategy.jpg\x27) }}\"
                 alt=\"Jeux de stratégie et échecs\"
                 class=\"img-fluid rounded w-100 border border-secondary border-opacity-25\"
                 style=\"height: 170px; object-fit: cover;\">
        </div>
        <div class=\"col-md-7 order-1 order-md-2\">
            <h2 class=\"h5 fw-semibold text-light mb-2\">Jeux de stratégie</h2>
            <p class=\"small text-secondary mb-0\">
                J\x27apprécie les jeux de stratégie comme les échecs ou le poker, où il faut anticiper, gérer l\x27incertitude,
                analyser les probabilités et s\x27adapter aux décisions de l\x27adversaire.
            </p>
        </div>
    </section>

    {# 5. Computer Science & Réseaux : image à droite #}
    <section class=\"row g-4 align-items-center py-4 border-bottom border-secondary border-opacity-25\">
        <div class=\"col-md-7\">
            <h2 class=\"h5 fw-semibold text-light mb-2\">Computer Science &amp; Réseaux</h2>
            <p class=\"small text-secondary mb-0\">
                En dehors de ce qu\x27on voit en cours, j\x27aime me renseigner et découvrir de nouvelles choses sur l\x27informatique :
                explorer de nouveaux outils, comprendre comment fonctionnent les systèmes et les réseaux et suivre ce qui se fait de nouveau.
            </p>
        </div>
        <div class=\"col-md-5\">
            <img src=\"{{ asset(\x27images/tech_network.jpg\x27) }}\"
                 alt=\"Computer Science et Réseaux\"
                 class=\"img-fluid rounded w-100 border border-secondary border-opacity-25\"
                 style=\"height: 170px; object-fit: cover;\">
        </div>
    </section>

    {# 6. Vulgarisation scientifique & sciences sociales : image à gauche #}
    <section class=\"row g-4 align-items-center pt-4\">
        <div class=\"col-md-5 order-2 order-md-1\">
            <img src=\"{{ asset(\x27images/OIP.jpg\x27) }}\"
                 alt=\"Vulgarisation scientifique et sciences sociales\"
                 class=\"img-fluid rounded w-100 border border-secondary border-opacity-25\"
                 style=\"height: 170px; object-fit: cover;\">
        </div>
        <div class=\"col-md-7 order-1 order-md-2\">
            <h2 class=\"h5 fw-semibold text-light mb-2\">Vulgarisation scientifique &amp; sciences sociales</h2>
            <p class=\"small text-secondary mb-0\">
                J\x27ai toujours aimé découvrir comment fonctionne notre monde, aussi bien sur le plan scientifique que sur
                les comportements humains, la société et l\x27organisation collective. La vulgarisation rend ces sujets accessibles
                et passionnants à explorer.
            </p>
        </div>
    </section>

</div>
{% endblock %}", "portail/loisirs.html.twig", "/workspaces/portfolio/templates/portail/loisirs.html.twig");
    }
}
