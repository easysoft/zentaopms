<?php

/**
 * The ai module en lang file of ZenTaoPMS.
 *
 * @copyright   Copyright 2009-2023 禅道软件（青岛）集团有限公司(ZenTao Software (Qingdao) Co., Ltd. www.zentao.net)
 * @license     ZPL(https://zpl.pub/page/zplv12.html) or AGPL(https://www.gnu.org/licenses/agpl-3.0.en.html)
 * @author      Wenrui LI <liwenrui@easycorp.ltd>
 * @package     ai
 * @link        https://www.zentao.net
 */
$lang->aiapp->common           = 'AI';
$lang->aiapp->squareCategories = array('collection' => 'My collection', 'discovery' => 'Discovery', 'latest' => 'Latest');
$lang->aiapp->newVersionTip    = 'The mini-program has been updated on %s. The above is the past record.';
$lang->aiapp->noMiniProgram    = 'The mini program you visited does not exist.';
$lang->aiapp->title            = 'Mini Programs';
$lang->aiapp->unpublishedTip   = 'The mini program you are using is not published.';
$lang->aiapp->noModelError     = 'No language model is configured, please contact the administrator.';
$lang->aiapp->chatNoResponse   = 'Something went wrong.';
$lang->aiapp->more             = 'More';
$lang->aiapp->collect          = 'Collect';
$lang->aiapp->deleted          = 'Deleted';
$lang->aiapp->clear            = 'Reset';
$lang->aiapp->modelCurrent     = 'Current Model';
$lang->aiapp->categoryList     = array('work' => 'Work', 'personal' => 'Personal', 'life' => 'Life', 'creative' => 'Creative', 'others' => 'Others');
$lang->aiapp->generate         = 'Generate';
$lang->aiapp->regenerate       = 'Regenerate';
$lang->aiapp->emptyNameWarning = '「%s」 cannot be empty';
$lang->aiapp->chatTip          = 'Please enter the field content on the left and try generating the results.';
$lang->aiapp->noModel          = array('The language model has not been configured yet. Please contact the administrator or go to the backend to configure <a id="to-language-model"> the language model.</a>。', 'If the relevant configuration has been completed, please try <a id="reload-current">reloading</a> the page.');
$lang->aiapp->clearContext     = 'The context content has been cleared.';
$lang->aiapp->newChatTip       = 'Please enter the fields on the left to start a new conversation.';
$lang->aiapp->disabledTip      = 'The current mini program is disabled.';
$lang->aiapp->continueasking   = 'Continue asking';

$lang->aiapp->miniProgramSquare  = 'Browse General Agent List';
$lang->aiapp->collectMiniProgram = 'Collect General Agent';
$lang->aiapp->miniProgramChat    = 'Execute General Agent';
$lang->aiapp->view               = 'View General Agent Details';
$lang->aiapp->browseConversation = 'Browse Conversation';
$lang->aiapp->manageGeneralAgent = 'Manage General Agent';
$lang->aiapp->models             = 'Browse Model List';
$lang->aiapp->toolkit            = 'AI Toolkit';
$lang->aiapp->viewAiToolkit      = 'View AI Toolkit';

$lang->aiapp->id                 = 'ID';
$lang->aiapp->model              = 'Model Name';
$lang->aiapp->modelID            = 'ID du modèle';
$lang->aiapp->abilities          = 'Capacités';
$lang->aiapp->converse           = 'Converse';
$lang->aiapp->pageSummary        = 'Total %s items.';
$lang->aiapp->searchModels       = 'Rechercher des modèles';
$lang->aiapp->abilityTypes       = [];

$lang->aiapp->abilityTypes['chat']             = 'Chat';
$lang->aiapp->abilityTypes['function-calling'] = 'Appel de fonction';
$lang->aiapp->abilityTypes['reasoning']        = 'Raisonnement';
$lang->aiapp->abilityTypes['embedding']        = 'Embedding';

$lang->aiapp->tips = new stdClass();
$lang->aiapp->tips->noData = 'No data';

$lang->aiapp->langData                     = new stdClass();
$lang->aiapp->langData->name               = 'ZenTao';
$lang->aiapp->langData->storyReview        = 'Revue d\'exigence';
$lang->aiapp->langData->storyReviewHint    = 'Réviser les exigences de la page actuelle';
$lang->aiapp->langData->storyReviewMessage = "Voici l'exigence à réviser :\n\n### Titre de l'exigence\n\n{title}\n\n### Description de l'exigence\n\n{spec}\n\n### Critères d'acceptation de l'exigence\n\n{verify}";
$lang->aiapp->langData->aiReview           = 'Revue IA';
$lang->aiapp->langData->currentPage        = 'Page actuelle';
$lang->aiapp->langData->story              = 'Exigence';
$lang->aiapp->langData->demand             = 'Exigence du pool de demandes';
$lang->aiapp->langData->bug                = 'BUG';
$lang->aiapp->langData->doc                = 'Document';
$lang->aiapp->langData->design             = 'Conception';
$lang->aiapp->langData->feedback           = 'Retour';
$lang->aiapp->langData->currentDocContent  = 'Document actuel';
$lang->aiapp->langData->globalMemoryTitle  = 'All';
$lang->aiapp->langData->zaiConfigNotValid  = 'La configuration ZAI n\'a pas encore été effectuée. Veuillez contacter l\'administrateur pour <a href="{zaiConfigUrl}">configurer ZAI</a>.<br>Si la configuration correspondante a été terminée, veuillez essayer de recharger la page.';
$lang->aiapp->langData->unauthorizedError  = 'Échec d\'autorisation, clé API invalide. Veuillez contacter l\'administrateur pour <a href="{zaiConfigUrl}">configurer ZAI</a>.<br>Si la configuration correspondante a été terminée, veuillez essayer de recharger la page.';
$lang->aiapp->langData->processDataPrefix  = "Les données à traiter sont les suivantes :\n{data}";
$lang->aiapp->langData->processedDataResult= "Les données traitées sont les suivantes :\n```json\n{data}\n```";
$lang->aiapp->langData->agentResultSummary = 'Expliquez les changements de données dans la solution en une phrase courte et facile à comprendre. N\'utilisez pas de saut de ligne.';
$lang->aiapp->langData->promptResultTitle  = 'Titre de la solution, si aucun titre approprié n\'est disponible';
$lang->aiapp->langData->promptExtraLimit   = 'Normalement, l\'outil `{toolName}` ne doit être appelé qu\'une seule fois, sauf si l\'utilisateur demande plusieurs solutions.';
$lang->aiapp->langData->promptResultReturn = 'Les données traitées ont été affichées sur l\'interface. Pas besoin de répéter l\'affichage, ni de décrire ou d\'expliquer davantage. Ne montrez pas les données JSON brutes du résultat traité à l\'utilisateur. Rappelez-moi simplement que je peux utiliser ces données en cliquant sur le bouton « Appliquer au formulaire {formName} ».';
$lang->aiapp->langData->goTesting          = 'Aller au test';
$lang->aiapp->langData->notSupportPreview  = 'Aperçu non pris en charge pour ce contenu';
$lang->aiapp->langData->dataListSizeInfo   = 'Total %s éléments';
$lang->aiapp->langData->promptTestDataIntro= 'Voici l\'exemple {type} de {name} :';
$lang->aiapp->langData->searchingKLibs     = 'Recherche de bases de connaissances...';
$lang->aiapp->langData->knowledgeLibsPrompt = 'Cette conversation fait référence aux bases de connaissances `{knowledgeLibs}`. Si nécessaire, appelez `{toolName}` et répondez à partir des titres, contenus et sources retournés. Les bases et types d\'objets enregistrés déterminent le périmètre ; les paramètres de l\'outil ne peuvent pas le modifier. Les identifiants peuvent servir de termes de recherche, mais ne sont pas des filtres par identifiant. L\'absence de résultat ne prouve pas l\'absence de connaissances pertinentes, et un échec de recherche ne signifie pas un résultat vide. Signalez ces situations fidèlement sans inventer de contenu.';
$lang->aiapp->langData->searchZentaoKnowledges     = 'Rechercher dans les connaissances ZenTao';
$lang->aiapp->langData->searchZentaoKnowledgesDesc = 'Recherche dans les bases ZenTao référencées par vecteurs sémantiques ou mots-clés littéraux dans les titres et contenus. Retourne les titres, contenus et attributs des sources. La conversation fournit les filtres de bases et de types d\'objets.';
$lang->aiapp->langData->knowledgeSearchStrategy   = 'Pour des fragments de titre, noms, identifiants ou messages d\'erreur connus, privilégiez type=keyword avec keywords pour rechercher des sous-chaînes littérales. Pour des concepts, synonymes ou questions en langage naturel, utilisez type=chunk avec prompt pour la recherche vectorielle sémantique ; utilisez type=content avec prompt pour obtenir le contenu complet. Le type par défaut est chunk. En mode keyword, matchMode=any (par défaut) convient aux termes alternatifs ; all exige tous les termes dans la même connaissance. Différents termes peuvent correspondre séparément à son titre et à son corps, sans combiner plusieurs connaissances ni concaténer titre et corps pour trouver un terme. Si les résultats sont vides ou peu pertinents, réduisez les termes, passez de all à any, reformulez la question ou changez de mode disponible. Arrêtez lorsque les informations suffisent ; les deux modes ne sont pas toujours nécessaires. keyword retourne le corps enregistré complet avec similarity=null, par identifiant décroissant, sans classement sémantique.';
$lang->aiapp->langData->knowledgeSearchPrompt     = 'Requis uniquement pour les modes vectoriels chunk/content : question en langage naturel ou description sémantique pertinente. Le mode keyword utilise keywords et ne nécessite pas prompt.';
$lang->aiapp->langData->knowledgeSearchKeywords   = 'Requis uniquement pour keyword : mots-clés littéraux séparés par des espaces, par exemple "connexion motdepasse", pas un tableau. Au plus 20 termes distincts de 200 caractères Unicode maximum chacun. Les espaces séparent les termes ; le pourcentage et le soulignement sont littéraux, pas des jokers.';
$lang->aiapp->langData->knowledgeSearchType       = 'chunk : recherche vectorielle sémantique renvoyant des extraits (par défaut) ; content : recherche vectorielle sémantique renvoyant le contenu complet ; keyword : recherche littérale dans les titres et corps enregistrés de bases précises, avec contenu complet, sans global.';
$lang->aiapp->langData->knowledgeSearchMatchMode  = 'Uniquement pour keyword. any (par défaut) : OR entre les termes, au moins un doit correspondre. all : AND entre les termes, chacun doit correspondre à la même connaissance. Examinez séparément titre et corps, sans concaténer les champs ni combiner plusieurs connaissances.';
$lang->aiapp->langData->knowledgeSearchLimit      = 'Nombre maximal de résultats, entier de 1 à 100. Valeur par défaut : 5.';
$lang->aiapp->langData->knowledgeSearchInvalidArgs= 'type doit être chunk, content ou keyword ; limit doit être un entier de 1 à 100. chunk/content nécessitent un prompt non vide. keyword nécessite des keywords non vides séparés par des espaces, au plus 20 termes distincts de 200 caractères chacun ; matchMode doit être any ou all (par défaut any).';
$lang->aiapp->langData->knowledgeSearchVectorOnly = 'Les références actuelles incluent global ; le mode keyword est indisponible. Utilisez type=chunk ou type=content avec prompt et conservez le périmètre de la conversation.';
$lang->aiapp->langData->knowledgeSearchNoReferences = 'Cette conversation ne référence aucune base de connaissances. Sélectionnez d\'abord une base.';
$lang->aiapp->langData->knowledgeReferencesInvalid  = 'Les filtres de connaissances de cette conversation ne sont pas reconnus. Sélectionnez à nouveau les bases et créez une nouvelle conversation.';
$lang->aiapp->langData->knowledgeSearchEmpty      = 'Aucun résultat accessible ne correspond dans les bases de connaissances référencées.';
$lang->aiapp->langData->knowledgeSearchFailed     = 'La recherche de connaissances a échoué. Veuillez réessayer plus tard.';
$lang->aiapp->langData->codingKnowledgeUnavailable = 'Le composant de codage actuel ne peut pas enregistrer les références aux connaissances. Mettez-le à jour et réessayez, ou utilisez une conversation ordinaire.';
$lang->aiapp->langData->recentChats        = 'Chats récents';
$lang->aiapp->langData->coding             = 'Codage';
$lang->aiapp->langData->codingWorkspaceName        = 'Codage ZenTao · {scope}';
$lang->aiapp->langData->codingWorkspaceProduct     = 'Produit #{id}';
$lang->aiapp->langData->codingWorkspaceProject     = 'Projet #{id}';
$lang->aiapp->langData->codingWorkspaceExecution   = 'Execution #{id}';
$lang->aiapp->langData->codingUnavailable          = 'La fonction de codage est indisponible. Veuillez vérifier la version du service ZAI et les composants de l\'interface.';
$lang->aiapp->langData->codingAgentUnavailable     = 'Aucun agent de codage disponible. Veuillez vérifier la configuration ZAI.';
$lang->aiapp->langData->codingContextChanged       = 'Le service de codage ou l\'utilisateur a changé. Veuillez relancer l\'agent.';
$lang->aiapp->langData->codingWorkspaceUnavailable = 'L\'espace de travail de codage est indisponible. Veuillez réessayer ou vérifier son état.';
$lang->aiapp->langData->codingStartFailed          = 'Impossible de démarrer la session de codage. Veuillez réessayer plus tard.';
$lang->aiapp->langData->aiTeammateTasks    = 'Tâches de l\'employé numérique';

$lang->aiapp->langData->searchTasks         = 'Rechercher les tâches de l\'employé numérique';
$lang->aiapp->langData->noTasksTip          = 'Aucune tâche de l\'employé numérique';
$lang->aiapp->langData->noSelectChatTip     = 'Veuillez sélectionner une tâche de l\'employé numérique';
$lang->aiapp->langData->formFillTitle       = 'Remplissage du formulaire';
$lang->aiapp->langData->formFillUserMessage = 'Veuillez remplir le formulaire en fonction des informations de la page actuelle';
$lang->aiapp->langData->formPageContext     = 'Contexte de la page actuelle';
$lang->aiapp->langData->formCurrentData     = 'Données actuelles du formulaire';
$lang->aiapp->langData->formFillableFields  = 'Champs remplissables';
$lang->aiapp->langData->formFieldDefinition = 'Définitions des champs';
$lang->aiapp->langData->formRequiredField   = 'Obligatoire';
$lang->aiapp->langData->formReturnJSONArray = 'Veuillez retourner un tableau JSON, chaque élément du tableau correspond à une ligne de données, les clés correspondent aux noms des champs remplissables. Les champs obligatoires doivent avoir des valeurs.';
$lang->aiapp->langData->formZentaoAPITip    = "Veuillez d'abord utiliser l'outil zentao-api-readonly pour obtenir les données de contexte nécessaires, puis utilisez l'outil submitFormData pour retourner les données du formulaire remplies. Les champs obligatoires doivent avoir des valeurs.\nNormalement, submitFormData n'a besoin d'être appelé qu'une seule fois, sauf si l'utilisateur demande plusieurs solutions.";
$lang->aiapp->langData->formResultGenerated = 'Les données du formulaire ont été générées.';
$lang->aiapp->langData->formCurrentTarget   = 'Actuel';
$lang->aiapp->langData->stepDescription     = 'Description de l\'étape';
$lang->aiapp->langData->expectDescription   = 'Résultat attendu';

$lang->aiapp->langData->submitFormDisplayName = 'Soumettre les données du formulaire';
$lang->aiapp->langData->submitFormDescription = 'Retourner les données du formulaire remplies à l\'utilisateur';
$lang->aiapp->langData->vectorizedData        = 'Données vectorisées';

$lang->aiapp->langData->processTextFailed     = 'Le traitement du texte par l\'IA a échoué. Veuillez réessayer plus tard.';
$lang->aiapp->langData->processTextCommands   = [];
$lang->aiapp->langData->processTextCommands[] = ['key' => 'translate', 'text' => 'Traduire', 'edit' => 'replace'];
$lang->aiapp->langData->processTextCommands[] = ['key' => 'polish', 'text' => 'Peaufiner', 'edit' => 'replace'];
$lang->aiapp->langData->processTextCommands[] = ['key' => 'continue', 'text' => 'Continuer', 'edit' => 'insertAfter'];
$lang->aiapp->langData->processTextCommands[] = ['key' => 'extend', 'text' => 'Étoffer', 'edit' => 'replace'];

$lang->aiapp->toolkitTitle = 'ZenTao Toolkit';
$lang->aiapp->toolkitItems = array();
$lang->aiapp->toolkitItems['cli']    = array('title' => 'CLI Skill');
$lang->aiapp->toolkitItems['mcp']    = array('title' => 'MCP Service');
$lang->aiapp->toolkitItems['cli']['image']    = 'static/images/zentao-cli.png';
$lang->aiapp->toolkitItems['cli']['subtitle'] = "Permettre aux outils Agents d'utiliser ZenTao en ligne de commande";
$lang->aiapp->toolkitItems['cli']['intro']    = <<<'MARKDOWN'
La compétence ZenTao CLI permet aux agents de consulter les produits, les exigences, les tâches et les bugs en ligne de commande, puis de créer ou modifier des données après votre confirmation. Elle utilise l'API 2.0 de ZenTao ; toutes les opérations respectent les permissions du compte courant dans ZenTao.

#### Prérequis

* Installez Node.js 18 ou une version ultérieure dans l'environnement où votre agent exécute les commandes. Cet environnement doit pouvoir accéder à votre site ZenTao.
* Utilisez au minimum ZenTao Open Source 22.0, Enterprise 13.0, Max 8.0 ou IPD 5.0. Certaines opérations nécessitent une version plus récente ; consultez l'aide `--help` de la commande concernée.
* Les commandes ci-dessous s'appliquent à zentao-cli 0.4.4 et aux versions ultérieures.

#### Démarrage rapide

##### Étape 1 : Installer la CLI et les compétences

Exécutez ces commandes dans un terminal, puis sélectionnez votre agent lorsque cela vous est demandé :

```sh
npm install -g zentao-cli
zentao skill install
```

Le programme d'installation prend en charge Claude Code, Cursor, Cherry Studio, Codex, OpenCode, VS Code, Antigravity et Gemini. Vous pouvez aussi préciser directement la cible, par exemple avec `zentao skill install codex`.

L'installation comprend la compétence `zentao-cli` pour les opérations courantes et `zentao-tour` pour une découverte guidée. Pour les autres agents compatibles avec les compétences, exportez-les avec `zentao skill export ./skills`, puis importez-les selon la procédure de l'agent.

##### Étape 2 : Se connecter dans le navigateur

Exécutez cette commande vous-même ou demandez à votre agent de le faire :

```sh
zentao login --web
```

Sur la page qui s'ouvre, saisissez l'adresse de votre site ZenTao, votre compte et votre mot de passe. La CLI enregistre le site, le compte et le Token, mais pas le mot de passe, puis sélectionne ce compte comme compte courant. Si un agent lance la connexion, il doit laisser le processus en cours jusqu'à ce que vous ayez terminé.

Si le navigateur ne s'ouvre pas automatiquement, utilisez le lien local affiché par la commande. Lorsque la CLI s'exécute sur un serveur distant ou dans un conteneur, ce lien désigne la machine qui exécute la CLI. Vous pouvez alors lancer `zentao login --no-browser` dans un terminal du même environnement d'exécution et suivre les instructions.

##### Étape 3 : Vérifier l'accès et commencer la conversation

```sh
zentao auth status --format=json
zentao product list --fields=id,name --page-size=5
```

La première commande indique la source d'authentification effective, le compte et le chemin de configuration, sans afficher de Token ni de mot de passe et sans les vérifier en ligne. La seconde consulte une page de produits dans ZenTao pour vérifier la connexion et les permissions.

Une fois la requête réussie, vous pouvez demander à votre agent :

* « Examine les exigences en cours de développement du produit 1, indique les principaux risques et précise le périmètre de la recherche. »
* « Analyse les étapes de reproduction et les causes possibles du bug 329, puis propose une démarche d'investigation. »
* « Prépare des tâches pour l'exécution 10. Présente d'abord le contenu prévu et attends ma confirmation avant de les créer dans ZenTao. »

Remplacez les identifiants d'exemple par les identifiants réels. Pour découvrir ZenTao, vous pouvez aussi demander : « Présente-moi ZenTao avec zentao-tour, en commençant par la consultation des produits. »

#### Commandes courantes et périmètre des requêtes

Le format est `zentao <resource> <action> [target] [options]`. Utilisez `list` pour les listes et `get` pour les détails. Sans action, la commande affiche l'aide.

| Objectif | Commande |
| --- | --- |
| Lister les noms et identifiants des produits | `zentao product list --fields=id,name` |
| Filtrer les bugs actifs du produit 1 | `zentao bug list --product=1 --filter 'status=active'` |
| Lire les détails d'un bug et convertir le texte enrichi en Markdown | `zentao bug get 329 --format=markdown --html-to-markdown` |
| Obtenir une sortie JSON structurée | `zentao product list --format=json` |

Les listes ne récupèrent qu'une page par défaut. `--filter`, `--search` et `--sort` ne traitent que les données récupérées. Pour obtenir des résultats complets, réduisez d'abord le périmètre avec des critères côté serveur, comme le produit ou le projet, puis utilisez `--all` sur les commandes qui prennent en charge la pagination. Récupérer toutes les pages augmente le nombre de requêtes et le temps d'attente.

Le terminal affiche par défaut un tableau compact. `--format=markdown` conserve le texte intégral ; `--format=json` renvoie `{ok,data,meta}` en conservant les types de champs et le HTML d'origine. Ajoutez explicitement `--html-to-markdown` pour convertir le texte enrichi.

Avant toute création, modification ou suppression, demandez à l'agent de présenter les objets concernés et les changements prévus pour confirmation. Si une requête d'écriture expire ou est annulée, vérifiez son résultat avant de la relancer afin d'éviter les doublons.

#### Comptes multiples et automatisation

```sh
zentao profile list
zentao profile use '<key>'
```

Remplacez `<key>` par l'identifiant complet du compte figurant dans la liste. `--profile <key>` sélectionne un compte uniquement pour la commande en cours. Les commandes métier choisissent les identifiants dans cet ordre : `--profile` explicite, identifiants d'environnement complets, puis compte courant enregistré.

Pour la CI ou les conteneurs, fournissez `ZENTAO_URL`, `ZENTAO_ACCOUNT` et `ZENTAO_TOKEN` (ou `ZENTAO_PASSWORD`) via la configuration des secrets de l'environnement. La connexion et les commandes de l'agent doivent utiliser le même environnement d'exécution. Si vous utilisez une configuration personnalisée, gardez la même valeur pour `--config` ou `ZENTAO_CONFIG_FILE`.

#### Mise à jour et aide

Après la mise à jour de la CLI, réinstallez les compétences pour actualiser leur contenu :

```sh
zentao self update
zentao skill install
```

Vous pouvez consulter les commandes, les paramètres et les versions minimales de ZenTao directement dans le terminal :

```sh
zentao help
zentao bug --help
zentao bug resolve --help
```

#### Questions fréquentes

* **L'agent ne trouve pas la commande ou la compétence :** Vérifiez que la CLI est installée dans l'environnement d'exécution de l'agent, que `zentao` est accessible via PATH et que les compétences sont installées et chargées pour cet agent.
* **Connexion absente (`E1006`) ou Token expiré (`E1004`) :** Vérifiez la source d'authentification avec `zentao auth status --format=json`. Pour un compte enregistré, reconnectez-vous en utilisant le même chemin de configuration. Pour des identifiants d'environnement, mettez à jour les valeurs correspondantes dans l'environnement d'exécution.
* **Permission refusée (`E2006`) ou version non prise en charge (`E2010`) :** Vérifiez les permissions ZenTao du compte courant et la version minimale indiquée dans l'aide `--help` de l'opération.
* **Vous préférez vous connecter sans installer la CLI localement ?** Si votre administrateur a déployé un service MCP distant, suivez les instructions « MCP Service » à gauche pour connecter un agent compatible avec l'adresse du service et votre Token personnel.
MARKDOWN;

$lang->aiapp->toolkitItems['mcp']['image']    = 'static/images/zentao-mcp.png';
$lang->aiapp->toolkitItems['mcp']['subtitle'] = "Permettre aux outils Agents d'utiliser ZenTao via le protocole MCP";
$lang->aiapp->toolkitItems['mcp']['intro']    = <<<'MARKDOWN'
Le service MCP de ZenTao est fourni par ZenTao CLI. La commande `zentao mcp-server` expose l'API ZenTao 2.0 aux agents via MCP (Model Context Protocol). Un administrateur déploie le service une seule fois, puis les utilisateurs connectent leurs agents avec l'URL du service et leur token personnel, sans installer zentao-cli localement. Le service ne conserve ni comptes, ni mots de passe, ni tokens. Chaque requête utilise les propres droits de l'utilisateur dans ZenTao.

#### Fonctionnalités principales

* **Déploiement centralisé** : Fournit les outils ZenTao via Streamable HTTP aux agents compatibles avec les services MCP distants.
* **Droits personnels** : Chaque requête contient le token ZenTao de l'utilisateur et respecte ses droits d'accès.
* **Périmètre configurable** : Limitez le service à la lecture seule ou à certains modules, ou séparez les outils de lecture et d'écriture pour les autoriser individuellement.
* **Configuration guidée** : La page intégrée `/start` aide les utilisateurs à obtenir un token et à générer la configuration de leurs agents.

#### Déploiement par l'administrateur

Le serveur doit pouvoir accéder au site ZenTao et disposer de Node.js 18.14.1 ou d'une version ultérieure (Bun est également pris en charge). Les agents doivent pouvoir atteindre l'adresse HTTPS du service. Les agents exécutés dans le cloud d'un fournisseur ne peuvent pas accéder à un service déployé uniquement sur un réseau interne.

Les exemples utilisent `https://zentao.example.com` pour le site ZenTao et `https://mcp.example.com` pour le service MCP. Remplacez ces adresses par les vôtres. Si ZenTao est installé dans un sous-répertoire, conservez-le dans l'URL du site.

##### Étape 1 : Installer et tester

```sh
npm install -g zentao-cli
zentao mcp-server https://zentao.example.com
```

Par défaut, le service s'exécute au premier plan sur `127.0.0.1:9090`. Il n'est pas nécessaire d'exécuter `zentao login` sur le serveur, ni de configurer un compte administrateur ou un token partagé. Vérifiez le processus depuis un autre terminal :

```sh
curl http://127.0.0.1:9090/healthz
```

La réponse `{"status":"ok"}` indique seulement que le processus fonctionne. Elle ne vérifie ni la connexion à ZenTao ni la validité d'un token.

| Option | Utilisation |
| --- | --- |
| `--host <host>`, `--port <port>` | Modifier l'adresse d'écoute et le port ; la valeur par défaut est `127.0.0.1:9090` |
| `--read-only` | Exposer uniquement les opérations de consultation |
| `--modules product,story,task,bug` | Exposer uniquement les modules sélectionnés ; tous sont activés par défaut |
| `--split-tools` | Séparer chaque module en outils `_read` et `_write` pour les autoriser individuellement |

Les options globales doivent précéder `mcp-server`. Redémarrez le service après toute modification des options de démarrage. Par exemple, pour définir le délai d'expiration des requêtes et limiter les opérations disponibles :

```sh
zentao --timeout 20000 mcp-server https://zentao.example.com --read-only --modules product,story,task,bug
```

##### Étape 2 : Assurer un fonctionnement permanent

Après un test réussi, utilisez un gestionnaire de processus comme systemd pour lancer le service au démarrage et le relancer en cas d'échec. Le compte de service doit pouvoir exécuter zentao et Node.js. Consultez le [guide de déploiement](https://github.com/easysoft/zentao-cli/blob/main/docs/mcp-server-standalone.md) pour un exemple de configuration systemd.

##### Étape 3 : Configurer un proxy inverse HTTPS

Laissez le processus MCP écouter sur localhost et utilisez un proxy inverse comme Nginx pour fournir l'accès HTTPS. Transférez les chemins `/mcp`, `/start` et `/start/token`.

* Conservez les en-têtes de requête `token`, `Authorization`, `Host`, `Origin` et `X-Zentao-Start`. Ne définissez pas de token fixe dans le proxy et ne journalisez ni les en-têtes d'authentification, ni le corps des requêtes ou des réponses.
* `/mcp` renvoie les résultats sous forme de flux SSE. Désactivez la mise en tampon du proxy et fixez un délai de lecture supérieur à 60 secondes et à la valeur de `--timeout`.
* `/start/token` utilise le compte et le mot de passe transmis pour obtenir un token. Limitez le débit des requêtes par adresse IP.
* Si vous utilisez un préfixe d'URL, transférez tous les chemins sous ce préfixe en retirant celui-ci. Avec plusieurs instances pour un même site, `/start` et `/start/token` doivent atteindre la même instance. Exécutez une instance distincte du service pour chaque site ZenTao.

La configuration Nginx complète figure dans le guide de déploiement. Si ZenTao utilise un certificat autosigné ou une autorité de certification interne, indiquez le fichier de certificat de cette autorité avec `NODE_EXTRA_CA_CERTS`.

##### Étape 4 : Vérifier et annoncer

Ouvrez `https://mcp.example.com/start` depuis un réseau externe, vérifiez l'adresse ZenTao et obtenez un token avec un compte utilisateur ordinaire. Effectuez une requête avec un agent en suivant la section « Configuration utilisateur » ci-dessous. Une fois les données métier effectivement renvoyées, communiquez aux utilisateurs la page de configuration, l'URL MCP, les prérequis réseau et les fonctionnalités disponibles.

##### Étape 5 : Mettre à jour et maintenir

Remplacez `<version>` par le numéro de version à installer :

```sh
npm install -g zentao-cli@<version>
sudo systemctl restart zentao-mcp
curl http://127.0.0.1:9090/healthz
```

La commande de redémarrage ci-dessus concerne le service systemd présenté dans le guide de déploiement. Vérifiez à nouveau un appel en lecture seule après une mise à jour ou une modification de configuration. Après un redémarrage, les utilisateurs doivent actualiser les pages de configuration déjà ouvertes.

#### Configuration utilisateur

##### Étape 1 : Ouvrir la page de configuration

Ouvrez l'adresse `https://mcp.example.com/start` fournie par l'administrateur et suivez les instructions pour obtenir un token avec votre propre compte ZenTao. La page génère la configuration de l'agent ou des instructions de connexion que vous pouvez lui transmettre directement. Aucune installation locale de la CLI n'est nécessaire.

Traitez votre token comme votre mot de passe ZenTao. Saisissez-le uniquement dans la configuration locale de votre agent ; ne l'envoyez pas à l'IA et ne l'ajoutez pas à un dépôt de projet. Lorsqu'il expire, obtenez-en un nouveau sur la page de configuration et mettez votre configuration à jour.

##### Étape 2 : Configurer l'agent

Choisissez **Streamable HTTP**, utilisez une URL de service contenant `/mcp` et authentifiez-vous avec l'en-tête de requête `token`. Pour Cursor (`~/.cursor/mcp.json`) et Claude Code (`~/.claude.json`), fusionnez la configuration suivante dans le fichier de configuration utilisateur en remplaçant l'URL du service et le token :

```json
{
  "mcpServers": {
    "zentao-remote": {
      "type": "http",
      "url": "https://mcp.example.com/mcp",
      "headers": { "token": "<your-zentao-token>" }
    }
  }
}
```

Conservez les autres services déjà configurés dans le fichier. Pour les autres agents, consultez « Configuration manuelle » sur la page de configuration. Chaque requête doit contenir soit un seul en-tête `token` non vide, soit un seul en-tête `Authorization: Bearer <token>`, jamais les deux.

##### Étape 3 : Vérifier une requête

Rechargez l'agent et envoyez :

```text
Utilise le service MCP zentao-remote pour lister les produits auxquels j'ai accès, en affichant uniquement leurs identifiants et leurs noms.
```

La configuration est réussie uniquement lorsque l'agent appelle un outil ZenTao et renvoie des données métier réelles. Un statut « Connecté » ou une liste d'outils ne prouve pas la validité du token. Si le module produit n'est pas activé, interrogez un module disponible.

Avant de créer, modifier ou supprimer des données, demandez à l'agent d'afficher les changements prévus et d'attendre votre confirmation. Si une écriture dépasse le délai imparti, vérifiez son résultat avant de la relancer. Le service MCP ne prend pas en charge l'envoi de pièces jointes locales ; utilisez ZenTao CLI sur votre ordinateur si nécessaire.

#### Questions fréquentes

| Symptôme | Action |
| --- | --- |
| Connexion impossible ou HTTP 502 | Vérifiez l'URL complète avec `/mcp`, l'accès au réseau interne ou au VPN, le processus du service et le proxy inverse |
| HTTP 401 | Configurez un seul en-tête d'authentification, retirez les espaces superflus et les paramètres de requête de l'URL, puis vérifiez que le proxy transmet l'en-tête |
| HTTP 405 ou `/sse` renvoie 404 | Choisissez Streamable HTTP et utilisez `/mcp` ; ouvrir directement `/mcp` dans un navigateur renvoie normalement 405 |
| Un outil renvoie `E1004` | Le token est invalide ou expiré ; obtenez-en un nouveau sur la page de configuration |
| Un outil renvoie `E2006` ou des outils sont absents | Vérifiez les droits du compte et les restrictions `--read-only` et `--modules` du service |
| Un outil renvoie `E2010` | La version actuelle de ZenTao ne prend pas en charge cette opération |
| Un outil renvoie `E5001` ou `E5002` | Vérifiez la connexion réseau entre le service et ZenTao, le délai d'expiration des requêtes ou la configuration du certificat de l'autorité de certification |
| La page de configuration signale une origine incorrecte ou un redémarrage du service | Actualisez la page ; si le problème persiste, demandez à l'administrateur de vérifier les en-têtes du proxy et l'affinité de session entre les instances |

#### Liens associés

* [Guide de déploiement du service MCP ZenTao](https://github.com/easysoft/zentao-cli/blob/main/docs/mcp-server-standalone.md)
* [Code source de ZenTao CLI](https://github.com/easysoft/zentao-cli)
MARKDOWN;
