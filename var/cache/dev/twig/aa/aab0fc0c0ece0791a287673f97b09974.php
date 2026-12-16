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

/* portail/presentation.html.twig */
class __TwigTemplate_ec284e2ab6d2eddca01316e956630074 extends Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "portail/presentation.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "portail/presentation.html.twig"));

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
        yield "    ";
        // line 7
        yield "    <section class=\"hero-box cv-header mb-4\">
        <div class=\"row align-items-center gy-3\">
            <div class=\"col-lg-8\">
                <p class=\"small text-secondary text-uppercase mb-1\" style=\"letter-spacing: 0.06em;\">
                    1<sup>re</sup> année de BUT Réseaux &amp; Télécommunications
                </p>
                <h1 class=\"display-6 fw-bold mb-1\">Maël Buffin</h1>
                <p class=\"h6 cv-job-target mb-3\">
                    Objectif : Stage / Alternance — Réseaux, Systèmes &amp; Cybersécurité
                </p>
                <p class=\"small text-secondary mb-0\">
                    Étudiant à l\x27IUT de Roanne, mes stages en PME m\x27ont appris à m\x27adapter rapidement, à m\x27organiser et à travailler avec rigueur en équipe.
                </p>
            </div>
            <div class=\"col-lg-4\">
                <div class=\"card card-glass\">
                    <div class=\"card-header\">Contact</div>
                    <div class=\"card-body small\">
                        <ul class=\"list-unstyled mb-0\">
                            <li class=\"mb-2\"><span class=\"text-secondary\">Tél :</span> 07 68 43 62 35</li>
                            <li class=\"mb-2\"><span class=\"text-secondary\">E-mail :</span> mael.buffin@mail.fr</li>
                            <li class=\"mb-0\"><span class=\"text-secondary\">Secteur :</span> Cours-la-Ville · Roanne</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class=\"row g-4\">
        ";
        // line 38
        yield "        <div class=\"col-lg-8\">
            <section class=\"card card-glass mb-4\">
                <div class=\"card-header\">
                    <h2 class=\"h6 mb-0\">Formations</h2>
                </div>
                <div class=\"card-body\">
                    <div class=\"cv-item\">
                        <span class=\"cv-date\">2026 — Présent</span>
                        <h3 class=\"h6 fw-bold mt-1 mb-1\">1<sup>re</sup> année de BUT Réseaux et Télécommunications</h3>
                        <p class=\"small text-light mb-1\">IUT de Roanne — Université Jean Monnet</p>
                        <p class=\"mb-0 small text-secondary\">
                            Réseaux, administration Linux, développement (PHP/Symfony, Python, C), télécommunications et bases de la cybersécurité.
                        </p>
                    </div>

                    <div class=\"cv-item\">
                        <span class=\"cv-date\">2024 — 2026</span>
                        <h3 class=\"h6 fw-bold mt-1 mb-1\">Baccalauréat Général</h3>
                        <p class=\"small text-light mb-1\">Lycée François Brossette</p>
                        <p class=\"mb-0 small text-secondary\">
                            Spécialités Mathématiques et SVT (Physique-Chimie en Première).
                        </p>
                    </div>
                </div>
            </section>

            <section class=\"card card-glass mb-4\">
                <div class=\"card-header\">
                    <h2 class=\"h6 mb-0\">Expériences professionnelles</h2>
                </div>
                <div class=\"card-body\">
                    <div class=\"cv-item\">
                        <span class=\"cv-date\">2025</span>
                        <h3 class=\"h6 fw-bold mt-1 mb-1\">Stage en entreprise — Eau Concept Piscine</h3>
                        <p class=\"small text-light mb-2\">Gleizé (Villefranche-sur-Saône)</p>
                        <ul class=\"small text-secondary mb-0\">
                            <li>Suivi administratif et relationnel : élaboration de devis et facturation.</li>
                            <li>Suivi commercial (clients et fournisseurs) et appui au pôle technique.</li>
                            <li>Travail en autonomie et suivi des partenaires au quotidien.</li>
                        </ul>
                    </div>

                    <div class=\"cv-item\">
                        <span class=\"cv-date\">2024</span>
                        <h3 class=\"h6 fw-bold mt-1 mb-1\">Stage d\x27observation et d\x27appui — FL Métal</h3>
                        <p class=\"small text-light mb-2\">Thizy</p>
                        <ul class=\"small text-secondary mb-0\">
                            <li>Découverte de l\x27organisation d\x27une entreprise industrielle sur le terrain.</li>
                            <li>Aide au suivi de dossiers, à la gestion d\x27informations et à l\x27archivage.</li>
                            <li>Participation aux étapes d\x27un projet en équipe dans le respect des consignes de sécurité.</li>
                        </ul>
                    </div>
                </div>
            </section>

            ";
        // line 94
        yield "            <section class=\"card card-glass no-print mb-4\">
                <div class=\"card-header\">
                    <h2 class=\"h6 mb-0\">Télécharger le CV (PDF)</h2>
                </div>
                <div class=\"card-body\">
                    ";
        // line 99
        if ((($tmp = (isset($context["acces_cv"]) || array_key_exists("acces_cv", $context) ? $context["acces_cv"] : (function () { throw new RuntimeError('Variable "acces_cv" does not exist.', 99, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 100
            yield "                        <div class=\"alert alert-success py-2 small\" role=\"alert\">
                            Merci <strong>";
            // line 101
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["visiteur"]) || array_key_exists("visiteur", $context) ? $context["visiteur"] : (function () { throw new RuntimeError('Variable "visiteur" does not exist.', 101, $this->source); })()), "nom", [], "any", false, false, false, 101), "html", null, true);
            yield "</strong>";
            if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["visiteur"]) || array_key_exists("visiteur", $context) ? $context["visiteur"] : (function () { throw new RuntimeError('Variable "visiteur" does not exist.', 101, $this->source); })()), "entreprise", [], "any", false, false, false, 101)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                yield " (";
                yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["visiteur"]) || array_key_exists("visiteur", $context) ? $context["visiteur"] : (function () { throw new RuntimeError('Variable "visiteur" does not exist.', 101, $this->source); })()), "entreprise", [], "any", false, false, false, 101), "html", null, true);
                yield ")";
            }
            yield ", l\x27accès au PDF est débloqué.
                        </div>
                        <div class=\"d-flex flex-wrap gap-2\">
                            <a href=\"";
            // line 104
            yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_cv_download");
            yield "\" class=\"btn btn-light btn-sm fw-semibold\" data-turbo=\"false\">
                                Télécharger le CV (PDF)
                            </a>
                            <button type=\"button\" class=\"btn btn-outline-secondary btn-sm text-light\" onclick=\"window.print()\">
                                Imprimer cette page
                            </button>
                        </div>
                    ";
        } else {
            // line 112
            yield "                        <p class=\"small text-secondary mb-3\">
                            Renseignez vos coordonnées pour débloquer le téléchargement du CV au format PDF.
                        </p>

                        ";
            // line 116
            if ((($tmp = (isset($context["erreur_formulaire"]) || array_key_exists("erreur_formulaire", $context) ? $context["erreur_formulaire"] : (function () { throw new RuntimeError('Variable "erreur_formulaire" does not exist.', 116, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 117
                yield "                            <div class=\"alert alert-danger py-2 small\" role=\"alert\">
                                ";
                // line 118
                yield (string) $this->escaper->escape((isset($context["erreur_formulaire"]) || array_key_exists("erreur_formulaire", $context) ? $context["erreur_formulaire"] : (function () { throw new RuntimeError('Variable "erreur_formulaire" does not exist.', 118, $this->source); })()), "html", null, true);
                yield "
                            </div>
                        ";
            }
            // line 121
            yield "
                        <form method=\"post\" action=\"";
            // line 122
            yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_presentation");
            yield "\" data-turbo=\"false\">
                            <input type=\"hidden\" name=\"action\" value=\"cv\">
                            <div class=\"row g-3\">
                                <div class=\"col-md-4\">
                                    <label for=\"nom\" class=\"form-label small\">Nom et prénom *</label>
                                    <input type=\"text\" class=\"form-control form-control-sm\" id=\"nom\" name=\"nom\" value=\"";
            // line 127
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["visiteur"]) || array_key_exists("visiteur", $context) ? $context["visiteur"] : (function () { throw new RuntimeError('Variable "visiteur" does not exist.', 127, $this->source); })()), "nom", [], "any", false, false, false, 127), "html", null, true);
            yield "\" placeholder=\"Ex. Jean Dupont\" required>
                                </div>
                                <div class=\"col-md-4\">
                                    <label for=\"entreprise\" class=\"form-label small\">Entreprise / École</label>
                                    <input type=\"text\" class=\"form-control form-control-sm\" id=\"entreprise\" name=\"entreprise\" value=\"";
            // line 131
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["visiteur"]) || array_key_exists("visiteur", $context) ? $context["visiteur"] : (function () { throw new RuntimeError('Variable "visiteur" does not exist.', 131, $this->source); })()), "entreprise", [], "any", false, false, false, 131), "html", null, true);
            yield "\" placeholder=\"Ex. Orange, IUT...\">
                                </div>
                                <div class=\"col-md-4\">
                                    <label for=\"email\" class=\"form-label small\">Adresse e-mail *</label>
                                    <input type=\"email\" class=\"form-control form-control-sm\" id=\"email\" name=\"email\" value=\"";
            // line 135
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["visiteur"]) || array_key_exists("visiteur", $context) ? $context["visiteur"] : (function () { throw new RuntimeError('Variable "visiteur" does not exist.', 135, $this->source); })()), "email", [], "any", false, false, false, 135), "html", null, true);
            yield "\" placeholder=\"nom@entreprise.fr\" required>
                                </div>
                            </div>
                            <div class=\"form-check mt-3\">
                                <input class=\"form-check-input\" type=\"checkbox\" id=\"consentement\" name=\"consentement\" required>
                                <label class=\"form-check-label small text-secondary\" for=\"consentement\">
                                    J\x27accepte l\x27enregistrement de mes coordonnées uniquement pour le suivi de candidature.
                                </label>
                            </div>
                            <div class=\"mt-3\">
                                <button type=\"submit\" class=\"btn btn-light btn-sm fw-semibold\">
                                    Accéder au CV PDF
                                </button>
                            </div>
                        </form>
                    ";
        }
        // line 151
        yield "                </div>
            </section>

            ";
        // line 155
        yield "            <div class=\"no-print\">
                ";
        // line 156
        if ((($tmp = (isset($context["erreur_admin"]) || array_key_exists("erreur_admin", $context) ? $context["erreur_admin"] : (function () { throw new RuntimeError('Variable "erreur_admin" does not exist.', 156, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 157
            yield "                    <div class=\"alert alert-danger py-2 small mt-3\" role=\"alert\">";
            yield (string) $this->escaper->escape((isset($context["erreur_admin"]) || array_key_exists("erreur_admin", $context) ? $context["erreur_admin"] : (function () { throw new RuntimeError('Variable "erreur_admin" does not exist.', 157, $this->source); })()), "html", null, true);
            yield "</div>
                ";
        }
        // line 159
        yield "
                ";
        // line 160
        if ((($tmp = (isset($context["is_admin"]) || array_key_exists("is_admin", $context) ? $context["is_admin"] : (function () { throw new RuntimeError('Variable "is_admin" does not exist.', 160, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 161
            yield "                    <section class=\"card card-glass mt-3\">
                        <div class=\"card-header d-flex justify-content-between align-items-center\">
                            <h2 class=\"h6 mb-0\">Suivi des téléchargements CV</h2>
                            <span class=\"small text-secondary\">Admin</span>
                        </div>
                        <div class=\"card-body\">
                            <div class=\"d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3\">
                                <a href=\"";
            // line 168
            yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_admin_export_csv");
            yield "\" class=\"btn btn-light btn-sm fw-semibold\" data-turbo=\"false\">
                                    Exporter en CSV
                                </a>
                                <form method=\"post\" action=\"";
            // line 171
            yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_presentation");
            yield "\" data-turbo=\"false\">
                                    <input type=\"hidden\" name=\"action\" value=\"admin_logout\">
                                    <button type=\"submit\" class=\"btn btn-outline-danger btn-sm\">Déconnexion</button>
                                </form>
                            </div>

                            ";
            // line 177
            if (Twig\Extension\CoreExtension::testEmpty((isset($context["logs_visiteurs"]) || array_key_exists("logs_visiteurs", $context) ? $context["logs_visiteurs"] : (function () { throw new RuntimeError('Variable "logs_visiteurs" does not exist.', 177, $this->source); })()))) {
                // line 178
                yield "                                <p class=\"small text-secondary mb-0\">Aucune inscription enregistrée.</p>
                            ";
            } else {
                // line 180
                yield "                                <div class=\"table-responsive\">
                                    <table class=\"table table-dark table-striped table-sm align-middle mb-0 small\">
                                        <thead>
                                            <tr>
                                                <th>Date</th>
                                                <th>Heure</th>
                                                <th>Nom</th>
                                                <th>Entreprise</th>
                                                <th>E-mail</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            ";
                // line 192
                $context['_parent'] = $context;
                $context['_seq'] = CoreExtension::ensureTraversable((isset($context["logs_visiteurs"]) || array_key_exists("logs_visiteurs", $context) ? $context["logs_visiteurs"] : (function () { throw new RuntimeError('Variable "logs_visiteurs" does not exist.', 192, $this->source); })()));
                foreach ($context['_seq'] as $context["_key"] => $context["log"]) {
                    // line 193
                    yield "                                                <tr>
                                                    <td>";
                    // line 194
                    yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["log"], "date", [], "any", false, false, false, 194), "html", null, true);
                    yield "</td>
                                                    <td>";
                    // line 195
                    yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["log"], "heure", [], "any", false, false, false, 195), "html", null, true);
                    yield "</td>
                                                    <td>";
                    // line 196
                    yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["log"], "nom", [], "any", false, false, false, 196), "html", null, true);
                    yield "</td>
                                                    <td>";
                    // line 197
                    yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["log"], "entreprise", [], "any", false, false, false, 197), "html", null, true);
                    yield "</td>
                                                    <td>";
                    // line 198
                    yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["log"], "email", [], "any", false, false, false, 198), "html", null, true);
                    yield "</td>
                                                </tr>
                                            ";
                }
                $_parent = $context['_parent'];
                unset($context['_seq'], $context['_key'], $context['log'], $context['_parent']);
                $context = array_intersect_key($context, $_parent);
                $context += $_parent;
                // line 201
                yield "                                        </tbody>
                                    </table>
                                </div>
                            ";
            }
            // line 205
            yield "                        </div>
                    </section>
                ";
        } else {
            // line 208
            yield "                    <button type=\"button\" class=\"admin-gear-btn\" data-bs-toggle=\"modal\" data-bs-target=\"#adminModal\" aria-label=\"Accès administrateur\">
                        &#9881;
                    </button>

                    <div class=\"modal fade\" id=\"adminModal\" tabindex=\"-1\" aria-labelledby=\"adminModalLabel\" aria-hidden=\"true\">
                        <div class=\"modal-dialog modal-dialog-centered\">
                            <div class=\"modal-content bg-dark text-light border-secondary\">
                                <div class=\"modal-header border-secondary\">
                                    <h3 class=\"modal-title h6 mb-0\" id=\"adminModalLabel\">Connexion administrateur</h3>
                                    <button type=\"button\" class=\"btn-close btn-close-white\" data-bs-dismiss=\"modal\" aria-label=\"Fermer\"></button>
                                </div>
                                <form method=\"post\" action=\"";
            // line 219
            yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_presentation");
            yield "\" data-turbo=\"false\">
                                    <div class=\"modal-body\">
                                        <input type=\"hidden\" name=\"action\" value=\"admin_login\">
                                        <label for=\"admin_code\" class=\"form-label small text-secondary\">Mot de passe</label>
                                        <input type=\"password\" class=\"form-control form-control-sm\" id=\"admin_code\" name=\"admin_code\" placeholder=\"Code...\" required>
                                    </div>
                                    <div class=\"modal-footer border-secondary\">
                                        <button type=\"button\" class=\"btn btn-outline-secondary btn-sm text-light\" data-bs-dismiss=\"modal\">Annuler</button>
                                        <button type=\"submit\" class=\"btn btn-light btn-sm fw-semibold\">Valider</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                ";
        }
        // line 234
        yield "            </div>
        </div>

        ";
        // line 238
        yield "        <div class=\"col-lg-4\">
            <section class=\"card card-glass mb-4\">
                <div class=\"card-header\">
                    <h2 class=\"h6 mb-0\">Compétences</h2>
                </div>
                <div class=\"card-body\">
                    <p class=\"small text-secondary mb-2\">Techniques</p>
                    <div class=\"d-flex flex-wrap gap-2 mb-3\">
                        <span class=\"badge-tech\">Réseaux &amp; systèmes</span>
                        <span class=\"badge-tech\">Administration Linux</span>
                        <span class=\"badge-tech\">HTML / CSS / Symfony</span>
                        <span class=\"badge-tech\">Python &amp; C</span>
                    </div>

                    <div class=\"p-2 rounded border border-secondary border-opacity-25 mb-3 small\">
                        <strong class=\"d-block text-light\">Cisco Networking Academy</strong>
                        <span class=\"text-secondary\">Introduction à la cybersécurité</span>
                    </div>

                    <p class=\"small text-secondary mb-2\">Savoir-être</p>
                    <ul class=\"small text-secondary mb-0\">
                        <li>Relationnel client et communication</li>
                        <li>Analyse et résolution de problèmes</li>
                        <li>Rigueur, autonomie et travail d\x27équipe</li>
                    </ul>
                </div>
            </section>

            <section class=\"card card-glass\">
                <div class=\"card-header\">
                    <h2 class=\"h6 mb-0\">Langues</h2>
                </div>
                <div class=\"card-body small\">
                    <ul class=\"list-unstyled mb-0\">
                        <li class=\"mb-2\"><strong>Anglais :</strong> Niveau B2</li>
                        <li class=\"mb-0\"><strong>Espagnol :</strong> Notions</li>
                    </ul>
                </div>
            </section>
        </div>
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
        return "portail/presentation.html.twig";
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
        return array (  437 => 238,  432 => 234,  414 => 219,  401 => 208,  396 => 205,  390 => 201,  380 => 198,  376 => 197,  372 => 196,  368 => 195,  364 => 194,  361 => 193,  357 => 192,  343 => 180,  339 => 178,  337 => 177,  328 => 171,  322 => 168,  313 => 161,  311 => 160,  308 => 159,  302 => 157,  300 => 156,  297 => 155,  292 => 151,  273 => 135,  266 => 131,  259 => 127,  251 => 122,  248 => 121,  242 => 118,  239 => 117,  237 => 116,  231 => 112,  220 => 104,  208 => 101,  205 => 100,  203 => 99,  196 => 94,  139 => 38,  107 => 7,  105 => 6,  92 => 5,  69 => 3,  46 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends \x27base.html.twig\x27 %}

{% block title %}{{ title }}{% endblock %}

{% block body %}
    {# En-tête du CV #}
    <section class=\"hero-box cv-header mb-4\">
        <div class=\"row align-items-center gy-3\">
            <div class=\"col-lg-8\">
                <p class=\"small text-secondary text-uppercase mb-1\" style=\"letter-spacing: 0.06em;\">
                    1<sup>re</sup> année de BUT Réseaux &amp; Télécommunications
                </p>
                <h1 class=\"display-6 fw-bold mb-1\">Maël Buffin</h1>
                <p class=\"h6 cv-job-target mb-3\">
                    Objectif : Stage / Alternance — Réseaux, Systèmes &amp; Cybersécurité
                </p>
                <p class=\"small text-secondary mb-0\">
                    Étudiant à l\x27IUT de Roanne, mes stages en PME m\x27ont appris à m\x27adapter rapidement, à m\x27organiser et à travailler avec rigueur en équipe.
                </p>
            </div>
            <div class=\"col-lg-4\">
                <div class=\"card card-glass\">
                    <div class=\"card-header\">Contact</div>
                    <div class=\"card-body small\">
                        <ul class=\"list-unstyled mb-0\">
                            <li class=\"mb-2\"><span class=\"text-secondary\">Tél :</span> 07 68 43 62 35</li>
                            <li class=\"mb-2\"><span class=\"text-secondary\">E-mail :</span> mael.buffin@mail.fr</li>
                            <li class=\"mb-0\"><span class=\"text-secondary\">Secteur :</span> Cours-la-Ville · Roanne</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class=\"row g-4\">
        {# Colonne principale (gauche) #}
        <div class=\"col-lg-8\">
            <section class=\"card card-glass mb-4\">
                <div class=\"card-header\">
                    <h2 class=\"h6 mb-0\">Formations</h2>
                </div>
                <div class=\"card-body\">
                    <div class=\"cv-item\">
                        <span class=\"cv-date\">2026 — Présent</span>
                        <h3 class=\"h6 fw-bold mt-1 mb-1\">1<sup>re</sup> année de BUT Réseaux et Télécommunications</h3>
                        <p class=\"small text-light mb-1\">IUT de Roanne — Université Jean Monnet</p>
                        <p class=\"mb-0 small text-secondary\">
                            Réseaux, administration Linux, développement (PHP/Symfony, Python, C), télécommunications et bases de la cybersécurité.
                        </p>
                    </div>

                    <div class=\"cv-item\">
                        <span class=\"cv-date\">2024 — 2026</span>
                        <h3 class=\"h6 fw-bold mt-1 mb-1\">Baccalauréat Général</h3>
                        <p class=\"small text-light mb-1\">Lycée François Brossette</p>
                        <p class=\"mb-0 small text-secondary\">
                            Spécialités Mathématiques et SVT (Physique-Chimie en Première).
                        </p>
                    </div>
                </div>
            </section>

            <section class=\"card card-glass mb-4\">
                <div class=\"card-header\">
                    <h2 class=\"h6 mb-0\">Expériences professionnelles</h2>
                </div>
                <div class=\"card-body\">
                    <div class=\"cv-item\">
                        <span class=\"cv-date\">2025</span>
                        <h3 class=\"h6 fw-bold mt-1 mb-1\">Stage en entreprise — Eau Concept Piscine</h3>
                        <p class=\"small text-light mb-2\">Gleizé (Villefranche-sur-Saône)</p>
                        <ul class=\"small text-secondary mb-0\">
                            <li>Suivi administratif et relationnel : élaboration de devis et facturation.</li>
                            <li>Suivi commercial (clients et fournisseurs) et appui au pôle technique.</li>
                            <li>Travail en autonomie et suivi des partenaires au quotidien.</li>
                        </ul>
                    </div>

                    <div class=\"cv-item\">
                        <span class=\"cv-date\">2024</span>
                        <h3 class=\"h6 fw-bold mt-1 mb-1\">Stage d\x27observation et d\x27appui — FL Métal</h3>
                        <p class=\"small text-light mb-2\">Thizy</p>
                        <ul class=\"small text-secondary mb-0\">
                            <li>Découverte de l\x27organisation d\x27une entreprise industrielle sur le terrain.</li>
                            <li>Aide au suivi de dossiers, à la gestion d\x27informations et à l\x27archivage.</li>
                            <li>Participation aux étapes d\x27un projet en équipe dans le respect des consignes de sécurité.</li>
                        </ul>
                    </div>
                </div>
            </section>

            {# Téléchargement du CV PDF #}
            <section class=\"card card-glass no-print mb-4\">
                <div class=\"card-header\">
                    <h2 class=\"h6 mb-0\">Télécharger le CV (PDF)</h2>
                </div>
                <div class=\"card-body\">
                    {% if acces_cv %}
                        <div class=\"alert alert-success py-2 small\" role=\"alert\">
                            Merci <strong>{{ visiteur.nom }}</strong>{% if visiteur.entreprise %} ({{ visiteur.entreprise }}){% endif %}, l\x27accès au PDF est débloqué.
                        </div>
                        <div class=\"d-flex flex-wrap gap-2\">
                            <a href=\"{{ path(\x27app_cv_download\x27) }}\" class=\"btn btn-light btn-sm fw-semibold\" data-turbo=\"false\">
                                Télécharger le CV (PDF)
                            </a>
                            <button type=\"button\" class=\"btn btn-outline-secondary btn-sm text-light\" onclick=\"window.print()\">
                                Imprimer cette page
                            </button>
                        </div>
                    {% else %}
                        <p class=\"small text-secondary mb-3\">
                            Renseignez vos coordonnées pour débloquer le téléchargement du CV au format PDF.
                        </p>

                        {% if erreur_formulaire %}
                            <div class=\"alert alert-danger py-2 small\" role=\"alert\">
                                {{ erreur_formulaire }}
                            </div>
                        {% endif %}

                        <form method=\"post\" action=\"{{ path(\x27app_presentation\x27) }}\" data-turbo=\"false\">
                            <input type=\"hidden\" name=\"action\" value=\"cv\">
                            <div class=\"row g-3\">
                                <div class=\"col-md-4\">
                                    <label for=\"nom\" class=\"form-label small\">Nom et prénom *</label>
                                    <input type=\"text\" class=\"form-control form-control-sm\" id=\"nom\" name=\"nom\" value=\"{{ visiteur.nom }}\" placeholder=\"Ex. Jean Dupont\" required>
                                </div>
                                <div class=\"col-md-4\">
                                    <label for=\"entreprise\" class=\"form-label small\">Entreprise / École</label>
                                    <input type=\"text\" class=\"form-control form-control-sm\" id=\"entreprise\" name=\"entreprise\" value=\"{{ visiteur.entreprise }}\" placeholder=\"Ex. Orange, IUT...\">
                                </div>
                                <div class=\"col-md-4\">
                                    <label for=\"email\" class=\"form-label small\">Adresse e-mail *</label>
                                    <input type=\"email\" class=\"form-control form-control-sm\" id=\"email\" name=\"email\" value=\"{{ visiteur.email }}\" placeholder=\"nom@entreprise.fr\" required>
                                </div>
                            </div>
                            <div class=\"form-check mt-3\">
                                <input class=\"form-check-input\" type=\"checkbox\" id=\"consentement\" name=\"consentement\" required>
                                <label class=\"form-check-label small text-secondary\" for=\"consentement\">
                                    J\x27accepte l\x27enregistrement de mes coordonnées uniquement pour le suivi de candidature.
                                </label>
                            </div>
                            <div class=\"mt-3\">
                                <button type=\"submit\" class=\"btn btn-light btn-sm fw-semibold\">
                                    Accéder au CV PDF
                                </button>
                            </div>
                        </form>
                    {% endif %}
                </div>
            </section>

            {# Accès administrateur discret #}
            <div class=\"no-print\">
                {% if erreur_admin %}
                    <div class=\"alert alert-danger py-2 small mt-3\" role=\"alert\">{{ erreur_admin }}</div>
                {% endif %}

                {% if is_admin %}
                    <section class=\"card card-glass mt-3\">
                        <div class=\"card-header d-flex justify-content-between align-items-center\">
                            <h2 class=\"h6 mb-0\">Suivi des téléchargements CV</h2>
                            <span class=\"small text-secondary\">Admin</span>
                        </div>
                        <div class=\"card-body\">
                            <div class=\"d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3\">
                                <a href=\"{{ path(\x27app_admin_export_csv\x27) }}\" class=\"btn btn-light btn-sm fw-semibold\" data-turbo=\"false\">
                                    Exporter en CSV
                                </a>
                                <form method=\"post\" action=\"{{ path(\x27app_presentation\x27) }}\" data-turbo=\"false\">
                                    <input type=\"hidden\" name=\"action\" value=\"admin_logout\">
                                    <button type=\"submit\" class=\"btn btn-outline-danger btn-sm\">Déconnexion</button>
                                </form>
                            </div>

                            {% if logs_visiteurs is empty %}
                                <p class=\"small text-secondary mb-0\">Aucune inscription enregistrée.</p>
                            {% else %}
                                <div class=\"table-responsive\">
                                    <table class=\"table table-dark table-striped table-sm align-middle mb-0 small\">
                                        <thead>
                                            <tr>
                                                <th>Date</th>
                                                <th>Heure</th>
                                                <th>Nom</th>
                                                <th>Entreprise</th>
                                                <th>E-mail</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            {% for log in logs_visiteurs %}
                                                <tr>
                                                    <td>{{ log.date }}</td>
                                                    <td>{{ log.heure }}</td>
                                                    <td>{{ log.nom }}</td>
                                                    <td>{{ log.entreprise }}</td>
                                                    <td>{{ log.email }}</td>
                                                </tr>
                                            {% endfor %}
                                        </tbody>
                                    </table>
                                </div>
                            {% endif %}
                        </div>
                    </section>
                {% else %}
                    <button type=\"button\" class=\"admin-gear-btn\" data-bs-toggle=\"modal\" data-bs-target=\"#adminModal\" aria-label=\"Accès administrateur\">
                        &#9881;
                    </button>

                    <div class=\"modal fade\" id=\"adminModal\" tabindex=\"-1\" aria-labelledby=\"adminModalLabel\" aria-hidden=\"true\">
                        <div class=\"modal-dialog modal-dialog-centered\">
                            <div class=\"modal-content bg-dark text-light border-secondary\">
                                <div class=\"modal-header border-secondary\">
                                    <h3 class=\"modal-title h6 mb-0\" id=\"adminModalLabel\">Connexion administrateur</h3>
                                    <button type=\"button\" class=\"btn-close btn-close-white\" data-bs-dismiss=\"modal\" aria-label=\"Fermer\"></button>
                                </div>
                                <form method=\"post\" action=\"{{ path(\x27app_presentation\x27) }}\" data-turbo=\"false\">
                                    <div class=\"modal-body\">
                                        <input type=\"hidden\" name=\"action\" value=\"admin_login\">
                                        <label for=\"admin_code\" class=\"form-label small text-secondary\">Mot de passe</label>
                                        <input type=\"password\" class=\"form-control form-control-sm\" id=\"admin_code\" name=\"admin_code\" placeholder=\"Code...\" required>
                                    </div>
                                    <div class=\"modal-footer border-secondary\">
                                        <button type=\"button\" class=\"btn btn-outline-secondary btn-sm text-light\" data-bs-dismiss=\"modal\">Annuler</button>
                                        <button type=\"submit\" class=\"btn btn-light btn-sm fw-semibold\">Valider</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                {% endif %}
            </div>
        </div>

        {# Colonne latérale (droite) : Compétences & Langues #}
        <div class=\"col-lg-4\">
            <section class=\"card card-glass mb-4\">
                <div class=\"card-header\">
                    <h2 class=\"h6 mb-0\">Compétences</h2>
                </div>
                <div class=\"card-body\">
                    <p class=\"small text-secondary mb-2\">Techniques</p>
                    <div class=\"d-flex flex-wrap gap-2 mb-3\">
                        <span class=\"badge-tech\">Réseaux &amp; systèmes</span>
                        <span class=\"badge-tech\">Administration Linux</span>
                        <span class=\"badge-tech\">HTML / CSS / Symfony</span>
                        <span class=\"badge-tech\">Python &amp; C</span>
                    </div>

                    <div class=\"p-2 rounded border border-secondary border-opacity-25 mb-3 small\">
                        <strong class=\"d-block text-light\">Cisco Networking Academy</strong>
                        <span class=\"text-secondary\">Introduction à la cybersécurité</span>
                    </div>

                    <p class=\"small text-secondary mb-2\">Savoir-être</p>
                    <ul class=\"small text-secondary mb-0\">
                        <li>Relationnel client et communication</li>
                        <li>Analyse et résolution de problèmes</li>
                        <li>Rigueur, autonomie et travail d\x27équipe</li>
                    </ul>
                </div>
            </section>

            <section class=\"card card-glass\">
                <div class=\"card-header\">
                    <h2 class=\"h6 mb-0\">Langues</h2>
                </div>
                <div class=\"card-body small\">
                    <ul class=\"list-unstyled mb-0\">
                        <li class=\"mb-2\"><strong>Anglais :</strong> Niveau B2</li>
                        <li class=\"mb-0\"><strong>Espagnol :</strong> Notions</li>
                    </ul>
                </div>
            </section>
        </div>
    </div>
{% endblock %}", "portail/presentation.html.twig", "/workspaces/portfolio/templates/portail/presentation.html.twig");
    }
}
