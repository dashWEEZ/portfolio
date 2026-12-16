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

/* portail/accueil.html.twig */
class __TwigTemplate_ef17838e9f333fcea0f75e293317a028 extends Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "portail/accueil.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "portail/accueil.html.twig"));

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

        yield (string) $this->escaper->escape((isset($context["title"]) || array_key_exists("title", $context) ? $context["title"] : (function () { throw new RuntimeError('Variable "title" does not exist.', 3, $this->source); })()), "html", null, true);
        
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

    <section class=\"hero-box mb-4\">
        <p class=\"small text-secondary text-uppercase mb-1\" style=\"letter-spacing: 0.06em;\">
            BUT Réseaux &amp; Télécommunications · 1<sup>re</sup> année · IUT de Roanne
        </p>
        <h1 class=\"display-6 fw-bold mb-2\">Maël Buffin</h1>
        <p class=\"h6 cv-job-target mb-3\">
            Groupe TP A2 — Réseaux, Systèmes &amp; Cybersécurité
        </p>
        <p class=\"small text-secondary mb-3\">
            Je suis étudiant en 1<sup>re</sup> année de BUT Réseaux et Télécommunications à l\x27IUT de Roanne (Université Jean Monnet).
            Après un baccalauréat général (spécialités Mathématiques et SVT) et deux stages en entreprise qui m\x27ont donné le sens du concret et de l\x27organisation, je construis aujourd\x27hui mes bases techniques autour des réseaux, de Linux, du développement web et de la cybersécurité.
        </p>
        <p class=\"small text-secondary mb-0\">
            J\x27aime apprendre en pratiquant, en testant et en comprenant comment les systèmes fonctionnent vraiment derrière l\x27écran — avec l\x27objectif de continuer à progresser vers la cybersécurité, les réseaux ou l\x27informatique appliquée, dans le cadre d\x27un futur stage ou d\x27une alternance.
        </p>
    </section>

    <section class=\"card card-glass\">
        <div class=\"card-header\">
            <h2 class=\"h6 mb-0\">Pour en savoir plus</h2>
        </div>
        <div class=\"card-body\">
            <p class=\"small text-secondary mb-3\">
                Vous pouvez consulter mon parcours et mon CV sur la page de présentation, découvrir mes preuves et analyses critiques sur le portfolio, ou parcourir mes loisirs et centres d\x27intérêt.
            </p>
            <div class=\"d-flex flex-wrap gap-2\">
                <a href=\"";
        // line 34
        yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_presentation");
        yield "\" class=\"btn btn-light btn-sm fw-semibold\">
                    Voir mon CV et ma présentation
                </a>
                <a href=\"";
        // line 37
        yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_portfolio");
        yield "\" class=\"btn btn-outline-secondary btn-sm text-light\">
                    Consulter le portfolio
                </a>
                <a href=\"";
        // line 40
        yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_loisirs");
        yield "\" class=\"btn btn-outline-secondary btn-sm text-light\">
                    Découvrir mes loisirs
                </a>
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
        return "portail/accueil.html.twig";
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
        return array (  147 => 40,  141 => 37,  135 => 34,  105 => 6,  92 => 5,  69 => 3,  46 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends \x27base.html.twig\x27 %}

{% block title %}{{ title }}{% endblock %}

{% block body %}
<div class=\"container py-5\" style=\"max-width: 980px;\">

    <section class=\"hero-box mb-4\">
        <p class=\"small text-secondary text-uppercase mb-1\" style=\"letter-spacing: 0.06em;\">
            BUT Réseaux &amp; Télécommunications · 1<sup>re</sup> année · IUT de Roanne
        </p>
        <h1 class=\"display-6 fw-bold mb-2\">Maël Buffin</h1>
        <p class=\"h6 cv-job-target mb-3\">
            Groupe TP A2 — Réseaux, Systèmes &amp; Cybersécurité
        </p>
        <p class=\"small text-secondary mb-3\">
            Je suis étudiant en 1<sup>re</sup> année de BUT Réseaux et Télécommunications à l\x27IUT de Roanne (Université Jean Monnet).
            Après un baccalauréat général (spécialités Mathématiques et SVT) et deux stages en entreprise qui m\x27ont donné le sens du concret et de l\x27organisation, je construis aujourd\x27hui mes bases techniques autour des réseaux, de Linux, du développement web et de la cybersécurité.
        </p>
        <p class=\"small text-secondary mb-0\">
            J\x27aime apprendre en pratiquant, en testant et en comprenant comment les systèmes fonctionnent vraiment derrière l\x27écran — avec l\x27objectif de continuer à progresser vers la cybersécurité, les réseaux ou l\x27informatique appliquée, dans le cadre d\x27un futur stage ou d\x27une alternance.
        </p>
    </section>

    <section class=\"card card-glass\">
        <div class=\"card-header\">
            <h2 class=\"h6 mb-0\">Pour en savoir plus</h2>
        </div>
        <div class=\"card-body\">
            <p class=\"small text-secondary mb-3\">
                Vous pouvez consulter mon parcours et mon CV sur la page de présentation, découvrir mes preuves et analyses critiques sur le portfolio, ou parcourir mes loisirs et centres d\x27intérêt.
            </p>
            <div class=\"d-flex flex-wrap gap-2\">
                <a href=\"{{ path(\x27app_presentation\x27) }}\" class=\"btn btn-light btn-sm fw-semibold\">
                    Voir mon CV et ma présentation
                </a>
                <a href=\"{{ path(\x27app_portfolio\x27) }}\" class=\"btn btn-outline-secondary btn-sm text-light\">
                    Consulter le portfolio
                </a>
                <a href=\"{{ path(\x27app_loisirs\x27) }}\" class=\"btn btn-outline-secondary btn-sm text-light\">
                    Découvrir mes loisirs
                </a>
            </div>
        </div>
    </section>

</div>
{% endblock %}", "portail/accueil.html.twig", "/workspaces/portfolio/templates/portail/accueil.html.twig");
    }
}
