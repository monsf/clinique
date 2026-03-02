<<<<<<< HEAD
<?php
// TEST DE CONNEXION INFINITYFREE
// Uploadez ce fichier à la racine de votre site InfinityFree
// Puis accédez à : https://votre-site.infinityfreeapp.com/test_bdd.php

echo "<h1>🔍 Test de connexion BDD InfinityFree</h1>";
echo "<hr>";

// VOS IDENTIFIANTS (même que dans pdo.php)
$host = 'sql123.infinityfree.com';
$dbname = 'if0_41082796_clinique_veterinaire_sae_s3';
$user = 'if0_41082796';
$password = 'Mahe1809';

echo "<h2>Configuration testée :</h2>";
echo "<ul>";
echo "<li><strong>Host:</strong> $host</li>";
echo "<li><strong>Database:</strong> $dbname</li>";
echo "<li><strong>User:</strong> $user</li>";
echo "<li><strong>Password:</strong> " . str_repeat('*', strlen($password)) . "</li>";
echo "</ul>";
echo "<hr>";

try {
    $dsn = "mysql:host=$host;dbname=$dbname;charset=utf8mb4";
    
    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_TIMEOUT => 10,
    ];
    
    echo "<p>⏳ Tentative de connexion...</p>";
    
    $connexion = new PDO($dsn, $user, $password, $options);
    
    echo "<h2 style='color:green'>✅ CONNEXION RÉUSSIE !</h2>";
    echo "<p>La base de données est accessible.</p>";
    
    // Test d'une requête
    $stmt = $connexion->query("SELECT VERSION() as version");
    $version = $stmt->fetch(PDO::FETCH_ASSOC);
    echo "<p><strong>Version MySQL:</strong> " . $version['version'] . "</p>";
    
    // Liste des tables
    echo "<h3>Tables dans la base de données :</h3>";
    $tables = $connexion->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
    if (count($tables) > 0) {
        echo "<ul>";
        foreach ($tables as $table) {
            echo "<li>$table</li>";
        }
        echo "</ul>";
    } else {
        echo "<p style='color:orange'>⚠️ Aucune table trouvée. Vous devez importer BDD.sql via phpMyAdmin.</p>";
    }
    
} catch (PDOException $e) {
    echo "<h2 style='color:red'>❌ ERREUR DE CONNEXION</h2>";
    echo "<p><strong>Message d'erreur:</strong></p>";
    echo "<pre style='background:#ffeeee;padding:10px;border:1px solid red'>";
    echo htmlspecialchars($e->getMessage());
    echo "</pre>";
    
    echo "<h3>🔧 Solutions possibles :</h3>";
    echo "<ol>";
    
    if (strpos($e->getMessage(), 'Access denied') !== false) {
        echo "<li><strong>Identifiants incorrects</strong><br>";
        echo "→ Vérifiez username et password dans votre panneau InfinityFree<br>";
        echo "→ Panneau InfinityFree → MySQL Databases → Cliquez sur votre BDD</li>";
    }
    
    if (strpos($e->getMessage(), 'Unknown database') !== false) {
        echo "<li><strong>Base de données inexistante</strong><br>";
        echo "→ Créez la BDD dans votre panneau InfinityFree<br>";
        echo "→ MySQL Databases → Create New Database</li>";
    }
    
    if (strpos($e->getMessage(), "Can't connect") !== false || strpos($e->getMessage(), 'Connection refused') !== false) {
        echo "<li><strong>Host incorrect</strong><br>";
        echo "→ Vérifiez le host (ex: sql306.infinityfree.com)<br>";
        echo "→ Le numéro (306, 307, etc.) change selon votre compte</li>";
    }
    
    echo "<li><strong>Vérifiez dans votre panneau InfinityFree :</strong><br>";
    echo "→ Allez sur https://app.infinityfree.net/<br>";
    echo "→ Cliquez sur votre site<br>";
    echo "→ MySQL Databases<br>";
    echo "→ Notez les VRAIS identifiants (host, database, user, password)</li>";
    echo "</ol>";
    
    echo "<h3>📞 Besoin d'aide ?</h3>";
    echo "<p>Posez votre question sur : <a href='https://forum.infinityfree.com/' target='_blank'>Forum InfinityFree</a></p>";
}

echo "<hr>";
echo "<p><small>⚠️ Supprimez ce fichier après le test (sécurité)</small></p>";
?>
=======





<!DOCTYPE html>
<html class="gl-light ui-neutral with-top-bar with-header application-chrome page-with-panels with-gl-container-queries " lang="en">
<head prefix="og: http://ogp.me/ns#">
<meta charset="utf-8">
<meta content="IE=edge" http-equiv="X-UA-Compatible">
<meta content="width=device-width, initial-scale=1" name="viewport">
<title>test_bdd.php · 90160f0e39cedabce99fb5fff7d94c7459cb4737 · FAYT ETHAN p2402802 / Clinique_Vet_Sae_S3 · GitLab</title>
<script>
//<![CDATA[
window.gon={};gon.api_version="v4";gon.default_avatar_url="https://forge.univ-lyon1.fr/assets/no_avatar-849f9c04a3a0d0cea2424ae97b27447dc64a7dbfae83c036c45b403392f0e8ba.png";gon.max_file_size=5;gon.asset_host=null;gon.webpack_public_path="/assets/webpack/";gon.relative_url_root="";gon.user_color_mode="gl-light";gon.user_color_scheme="white";gon.markdown_surround_selection=true;gon.markdown_automatic_lists=true;gon.markdown_maintain_indentation=false;gon.math_rendering_limits_enabled=true;gon.allow_immediate_namespaces_deletion=true;gon.iframe_rendering_enabled=false;gon.iframe_rendering_allowlist=[];gon.recaptcha_api_server_url="https://www.recaptcha.net/recaptcha/api.js";gon.recaptcha_sitekey="";gon.gitlab_url="https://forge.univ-lyon1.fr";gon.promo_url="https://about.gitlab.com";gon.forum_url="https://forum.gitlab.com";gon.docs_url="https://docs.gitlab.com";gon.revision="8138e9a8a2f";gon.feature_category="source_code_management";gon.gitlab_logo="/assets/gitlab_logo-2957169c8ef64c58616a1ac3f4fc626e8a35ce4eb3ed31bb0d873712f2a041a0.png";gon.secure=true;gon.sprite_icons="/assets/icons-dafe78f1f5f3f39844d40e6211b4b6b2b89533b96324c26e6ca12cfd6cf1b0ca.svg";gon.sprite_file_icons="/assets/file_icons/file_icons-90de312d3dbe794a19dee8aee171f184ff69ca9c9cf9fe37e8b254e84c3a1543.svg";gon.illustrations_path="/images/illustrations.svg";gon.emoji_sprites_css_path="/assets/emoji_sprites-bd26211944b9d072037ec97cb138f1a52cd03ef185cd38b8d1fcc963245199a1.css";gon.emoji_backend_version=4;gon.gridstack_css_path="/assets/lazy_bundles/gridstack-f42069e5c7b1542688660592b48f2cbd86e26b77030efd195d124dbd8fe64434.css";gon.test_env=false;gon.disable_animations=false;gon.suggested_label_colors={"#cc338b":"Magenta-pink","#dc143c":"Crimson","#c21e56":"Rose red","#cd5b45":"Dark coral","#ed9121":"Carrot orange","#eee600":"Titanium yellow","#009966":"Green-cyan","#8fbc8f":"Dark sea green","#6699cc":"Blue-gray","#e6e6fa":"Lavender","#9400d3":"Dark violet","#330066":"Deep violet","#36454f":"Charcoal grey","#808080":"Gray"};gon.first_day_of_week=0;gon.time_display_relative=true;gon.time_display_format=0;gon.ee=false;gon.jh=false;gon.dot_com=false;gon.uf_error_prefix="UF";gon.pat_prefix="glpat-";gon.keyboard_shortcuts_enabled=true;gon.broadcast_message_dismissal_path="/-/users/broadcast_message_dismissals";gon.diagramsnet_url="https://embed.diagrams.net";gon.version="18.8.5";gon.current_user_id=7475;gon.current_username="p2303777";gon.current_user_fullname="MISTOIHI SAMIA p2303777";gon.current_user_avatar_url="https://secure.gravatar.com/avatar/7b5c022529d086628f975a6d38da166b0c0fb7adf8f31d5cf2b94c86a1817cb1?s=80\u0026d=identicon";gon.text_editor="not_set";gon.features={"uiForOrganizations":false,"organizationSwitching":false,"findAndReplace":false,"removeMonitorMetrics":true,"newProjectCreationForm":false,"workItemsClientSideBoards":false,"glqlWorkItems":true,"glqlAggregation":false,"glqlTypescript":false,"archiveGroup":false,"accessibleLoadingButton":false,"projectStudioEnabled":true,"allowIframesInMarkdown":false,"inlineBlame":false,"repositoryFileTreeBrowser":false,"blobEditRefactor":false};
//]]>
</script>
<script>
//<![CDATA[
window.uploads_path = "/p2402802/clinique_vet_sae_s3/uploads";



//]]>
</script>

<script>
//<![CDATA[
var gl = window.gl || {};
gl.startup_calls = null;
gl.startup_graphql_calls = [{"query":"query getBlobInfo(\n  $projectPath: ID!\n  $filePath: [String!]!\n  $ref: String!\n  $refType: RefType\n  $shouldFetchRawText: Boolean!\n) {\n  project(fullPath: $projectPath) {\n    __typename\n    id\n    repository {\n      __typename\n      empty\n      blobs(paths: $filePath, ref: $ref, refType: $refType) {\n        __typename\n        nodes {\n          __typename\n          id\n          webPath\n          name\n          size\n          rawSize\n          rawTextBlob @include(if: $shouldFetchRawText)\n          fileType\n          language\n          path\n          blamePath\n          editBlobPath\n          gitpodBlobUrl\n          ideEditPath\n          forkAndEditPath\n          ideForkAndEditPath\n          codeNavigationPath\n          projectBlobPathRoot\n          forkAndViewPath\n          environmentFormattedExternalUrl\n          environmentExternalUrlForRouteMap\n          canModifyBlob\n          canModifyBlobWithWebIde\n          canCurrentUserPushToBranch\n          archived\n          storedExternally\n          externalStorage\n          externalStorageUrl\n          rawPath\n          replacePath\n          pipelineEditorPath\n          simpleViewer {\n            fileType\n            tooLarge\n            type\n            renderError\n          }\n          richViewer {\n            fileType\n            tooLarge\n            type\n            renderError\n          }\n        }\n      }\n    }\n  }\n}\n","variables":{"projectPath":"p2402802/clinique_vet_sae_s3","ref":"90160f0e39cedabce99fb5fff7d94c7459cb4737","refType":null,"filePath":"test_bdd.php","shouldFetchRawText":true}}];

if (gl.startup_calls && window.fetch) {
  Object.keys(gl.startup_calls).forEach(apiCall => {
   gl.startup_calls[apiCall] = {
      fetchCall: fetch(apiCall, {
        // Emulate XHR for Rails AJAX request checks
        headers: {
          'X-Requested-With': 'XMLHttpRequest'
        },
        // fetch won’t send cookies in older browsers, unless you set the credentials init option.
        // We set to `same-origin` which is default value in modern browsers.
        // See https://github.com/whatwg/fetch/pull/585 for more information.
        credentials: 'same-origin'
      })
    };
  });
}
if (gl.startup_graphql_calls && window.fetch) {
  const headers = {"X-CSRF-Token":"tS8JPdO7m5AmWv566SfCaltsi8TobDeUqozXyoGE1JUMUBbvpRV-x23NR_U8_cr3UWmxIxW7eJPJ-lyY72-xfg","x-gitlab-feature-category":"source_code_management"};
  const url = `https://forge.univ-lyon1.fr/api/graphql`

  const opts = {
    method: "POST",
    headers: {
      "Content-Type": "application/json",
      ...headers,
    }
  };

  gl.startup_graphql_calls = gl.startup_graphql_calls.map(call => ({
    ...call,
    fetchCall: fetch(url, {
      ...opts,
      credentials: 'same-origin',
      body: JSON.stringify(call)
    })
  }))
}


//]]>
</script>

<link rel="prefetch" href="/assets/webpack/monaco.2f50fc5f.chunk.js">

<link rel="stylesheet" href="/assets/application-cf4aa50cbc2dc9eb0c198d2424a0669f5788a487e0b84edbbd5535eb9d362c7d.css" />
<link rel="stylesheet" href="/assets/page_bundles/tree-87852cf755928d514a7c18c7bc442022c92b8887a274746dadf9ab0f18417de8.css" /><link rel="stylesheet" href="/assets/page_bundles/projects-5ff1d9a4f328199704b89fcdbf5501b932b19e481ac1139171ece972e7cf4c7f.css" /><link rel="stylesheet" href="/assets/page_bundles/commit_description-9e7efe20f0cef17d0606edabfad0418e9eb224aaeaa2dae32c817060fa60abcc.css" /><link rel="stylesheet" href="/assets/page_bundles/work_items-af321897c3b1ae7c1f6f0cb993681211b837df7ec8e5ff59e3795fd08ab83a13.css" /><link rel="stylesheet" href="/assets/page_bundles/notes_shared-8f7a9513332533cc4a53b3be3d16e69570e82bc87b3f8913578eaeb0dce57e21.css" />
<link rel="stylesheet" href="/assets/tailwind_cqs-803bc25d974cea7d6b5a09eb2f7afbe7cbe03c98a0b79af533c664c4b3d075aa.css" />


<link rel="stylesheet" href="/assets/fonts-deb7ad1d55ca77c0172d8538d53442af63604ff490c74acc2859db295c125bdb.css" />
<link rel="stylesheet" href="/assets/highlight/themes/white-c47e38e4a3eafd97b389c0f8eec06dce295f311cdc1c9e55073ea9406b8fe5b0.css" />

<script src="/assets/webpack/runtime.2d7f6004.bundle.js" defer="defer"></script>
<script src="/assets/webpack/main.4e14f048.chunk.js" defer="defer"></script>
<script src="/assets/webpack/tracker.4ac2efa2.chunk.js" defer="defer"></script>
<script>
//<![CDATA[
window.snowplowOptions = {"namespace":"gl","hostname":"forge.univ-lyon1.fr:443","postPath":"/-/collect_events","forceSecureTracker":true,"appId":"gitlab_sm"};
gl = window.gl || {};
gl.snowplowStandardContext = {"schema":"iglu:com.gitlab/gitlab_standard/jsonschema/1-1-7","data":{"environment":"self-managed","source":"gitlab-rails","correlation_id":"01KJJ0N10CZYXZ3DPD1PSHFY7C","plan":"free","extra":{},"user_id":"VT9SeWIGtsQZwJvA9zcKnjTR0Yp5qZYzM3PgkgnGA90=","global_user_id":"1wzZWMoypi1bPvepBenfORRVRHbvgXxcmCK53Aun+mM=","user_type":"human","is_gitlab_team_member":null,"namespace_id":36935,"ultimate_parent_namespace_id":36935,"project_id":41029,"feature_enabled_by_namespace_ids":null,"realm":"self-managed","deployment_type":"self-managed","instance_id":"f5c82296-3542-4f65-b1c2-1dda5e480b60","unique_instance_id":"e9abbee5-cb54-5525-ac40-d56fb72acea0","host_name":"forge.univ-lyon1.fr","instance_version":"18.8.5","context_generated_at":"2026-02-28T11:37:58.746Z"}};
gl.snowplowPseudonymizedPageUrl = "https://forge.univ-lyon1.fr/namespace36935/project41029/-/blob/:repository_path";
gl.maskedDefaultReferrerUrl = "https://forge.univ-lyon1.fr/namespace/project/-/tree/id";
gl.ga4MeasurementId = 'G-ENFH3X7M5Y';
gl.duoEvents = [];
gl.onlySendDuoEvents = false;


//]]>
</script>
<link rel="preload" href="/assets/application-cf4aa50cbc2dc9eb0c198d2424a0669f5788a487e0b84edbbd5535eb9d362c7d.css" as="style" type="text/css">
<link rel="preload" href="/assets/highlight/themes/white-c47e38e4a3eafd97b389c0f8eec06dce295f311cdc1c9e55073ea9406b8fe5b0.css" as="style" type="text/css">




<script src="/assets/webpack/commons-pages.groups.new-pages.import.gitlab_projects.new-pages.import.manifest.new-pages.projects.n-44c6c18e.606004de.chunk.js" defer="defer"></script>
<script src="/assets/webpack/commons-pages.search.show-super_sidebar.dcb4ef4b.chunk.js" defer="defer"></script>
<script src="/assets/webpack/super_sidebar.e69735ca.chunk.js" defer="defer"></script>
<script src="/assets/webpack/commons-pages.projects-pages.projects.activity-pages.projects.alert_management.details-pages.project-8c2226c2.4213297f.chunk.js" defer="defer"></script>
<script src="/assets/webpack/commons-pages.admin.application_settings-pages.admin.application_settings.appearances.preview_sign_i-508dffe9.443f1a02.chunk.js" defer="defer"></script>
<script src="/assets/webpack/commons-pages.admin.impersonation_tokens-pages.groups.issues-pages.groups.merge_requests-pages.group-6b79f70e.1497c876.chunk.js" defer="defer"></script>
<script src="/assets/webpack/commons-pages.import.bitbucket_server.new-pages.import.gitea.new-pages.import.gitlab_projects.new-pa-7a549248.80e44fb5.chunk.js" defer="defer"></script>
<script src="/assets/webpack/commons-pages.projects.blob.show-pages.projects.show-pages.projects.snippets.edit-pages.projects.sni-42df7d4c.ffb72640.chunk.js" defer="defer"></script>
<script src="/assets/webpack/commons-pages.projects.blob.show-pages.projects.show-pages.projects.snippets.show-pages.projects.tre-c684fcf6.49e2e9e8.chunk.js" defer="defer"></script>
<script src="/assets/webpack/commons-pages.projects.blob.edit-pages.projects.blob.new-pages.projects.blob.show-pages.projects.sho-ec79e51c.64cb1109.chunk.js" defer="defer"></script>
<script src="/assets/webpack/commons-pages.projects.blob.show-pages.projects.commits.show-pages.projects.show-pages.projects.tree.show.edb397ff.chunk.js" defer="defer"></script>
<script src="/assets/webpack/commons-pages.projects.blob.show-pages.projects.show-pages.projects.tree.show-pages.search.show.162f3850.chunk.js" defer="defer"></script>
<script src="/assets/webpack/ca242944.8a8fa80c.chunk.js" defer="defer"></script>
<script src="/assets/webpack/commons-pages.projects.blame.show-pages.projects.blob.show-pages.projects.show-pages.projects.tree.show.526b584b.chunk.js" defer="defer"></script>
<script src="/assets/webpack/commons-pages.projects.blob.show-pages.projects.show-pages.projects.tree.show.cbb35ebe.chunk.js" defer="defer"></script>
<script src="/assets/webpack/commons-pages.projects.blob.show-pages.projects.tree.show-treeList.5b5d8920.chunk.js" defer="defer"></script>
<script src="/assets/webpack/pages.projects.blob.show.8e09b528.chunk.js" defer="defer"></script>

<meta content="object" property="og:type">
<meta content="GitLab" property="og:site_name">
<meta content="test_bdd.php · 90160f0e39cedabce99fb5fff7d94c7459cb4737 · FAYT ETHAN p2402802 / Clinique_Vet_Sae_S3 · GitLab" property="og:title">
<meta content="Gitlab du département Informatique" property="og:description">
<meta content="https://forge.univ-lyon1.fr/assets/twitter_card-570ddb06edf56a2312253c5872489847a0f385112ddbcd71ccfa1570febab5d2.jpg" property="og:image">
<meta content="64" property="og:image:width">
<meta content="64" property="og:image:height">
<meta content="https://forge.univ-lyon1.fr/p2402802/clinique_vet_sae_s3/-/blob/90160f0e39cedabce99fb5fff7d94c7459cb4737/test_bdd.php" property="og:url">
<meta content="summary" property="twitter:card">
<meta content="test_bdd.php · 90160f0e39cedabce99fb5fff7d94c7459cb4737 · FAYT ETHAN p2402802 / Clinique_Vet_Sae_S3 · GitLab" property="twitter:title">
<meta content="Gitlab du département Informatique" property="twitter:description">
<meta content="https://forge.univ-lyon1.fr/assets/twitter_card-570ddb06edf56a2312253c5872489847a0f385112ddbcd71ccfa1570febab5d2.jpg" property="twitter:image">

<meta name="csrf-param" content="authenticity_token" />
<meta name="csrf-token" content="fL5dOxnLLJxvIstvh1f1opnII5Y_VHkJtIGsoOKPUOPFwULpb2XJyyS1cuBSjf0_k80ZccKDNg7X9yfyjGQ1CA" />
<meta name="csp-nonce" />
<meta name="action-cable-url" content="/-/cable" />
<link href="/-/manifest.json" rel="manifest">
<link rel="icon" type="image/png" href="/assets/favicon-72a2cad5025aa931d6ea56c3201d1f18e68a8cd39788c7c80d5b2b82aa5143ef.png" id="favicon" data-original-href="/assets/favicon-72a2cad5025aa931d6ea56c3201d1f18e68a8cd39788c7c80d5b2b82aa5143ef.png" />
<link rel="apple-touch-icon" type="image/x-icon" href="/assets/apple-touch-icon-b049d4bc0dd9626f31db825d61880737befc7835982586d015bded10b4435460.png" />
<link href="/search/opensearch.xml" rel="search" title="Search GitLab" type="application/opensearchdescription+xml">




<meta content="Gitlab du département Informatique" name="description">
<meta content="#F1F0F6" name="theme-color">
</head>

<body class="tab-width-8 gl-browser-chrome gl-platform-windows " data-namespace-id="36935" data-page="projects:blob:show" data-page-type-id="90160f0e39cedabce99fb5fff7d94c7459cb4737/test_bdd.php" data-project="clinique_vet_sae_s3" data-project-full-path="p2402802/clinique_vet_sae_s3" data-project-id="41029" data-project-studio-enabled="true">
<div id="js-tooltips-container"></div>

<script>
//<![CDATA[
gl = window.gl || {};
gl.client = {"isChrome":true,"isWindows":true};


//]]>
</script>


<header class="super-topbar js-super-topbar"></header>
<div class="layout-page js-page-layout page-with-super-sidebar">
<script>
//<![CDATA[
const outer = document.createElement('div');
outer.style.visibility = 'hidden';
outer.style.overflow = 'scroll';
document.body.appendChild(outer);
const inner = document.createElement('div');
outer.appendChild(inner);
const scrollbarWidth = outer.offsetWidth - inner.offsetWidth;
outer.parentNode.removeChild(outer);
document.documentElement.style.setProperty('--scrollbar-width', `${scrollbarWidth}px`);

//]]>
</script><aside class="js-super-sidebar super-sidebar super-sidebar-loading" data-command-palette="{&quot;project_files_url&quot;:&quot;/p2402802/clinique_vet_sae_s3/-/files/90160f0e39cedabce99fb5fff7d94c7459cb4737?format=json&quot;,&quot;project_blob_url&quot;:&quot;/p2402802/clinique_vet_sae_s3/-/blob/90160f0e39cedabce99fb5fff7d94c7459cb4737&quot;}" data-force-desktop-expanded-sidebar="" data-is-saas="false" data-root-path="/" data-sidebar="{&quot;whats_new_most_recent_release_items_count&quot;:3,&quot;whats_new_version_digest&quot;:&quot;216b3570203fa72394c66998b237a59653270aeb95aace325fef065a89fdf3b3&quot;,&quot;whats_new_read_articles&quot;:[],&quot;whats_new_mark_as_read_path&quot;:&quot;/-/whats_new/mark_as_read&quot;,&quot;is_logged_in&quot;:true,&quot;compare_plans_url&quot;:&quot;https://about.gitlab.com/pricing&quot;,&quot;context_switcher_links&quot;:[{&quot;title&quot;:&quot;Your work&quot;,&quot;link&quot;:&quot;/&quot;,&quot;icon&quot;:&quot;work&quot;},{&quot;title&quot;:&quot;Explore&quot;,&quot;link&quot;:&quot;/explore&quot;,&quot;icon&quot;:&quot;compass&quot;},{&quot;title&quot;:&quot;Profile&quot;,&quot;link&quot;:&quot;/-/user_settings/profile&quot;,&quot;icon&quot;:&quot;profile&quot;},{&quot;title&quot;:&quot;Preferences&quot;,&quot;link&quot;:&quot;/-/profile/preferences&quot;,&quot;icon&quot;:&quot;preferences&quot;}],&quot;current_menu_items&quot;:[{&quot;id&quot;:&quot;project_overview&quot;,&quot;title&quot;:&quot;Clinique_Vet_Sae_S3&quot;,&quot;entity_id&quot;:41029,&quot;link&quot;:&quot;/p2402802/clinique_vet_sae_s3&quot;,&quot;link_classes&quot;:&quot;shortcuts-project&quot;,&quot;is_active&quot;:false},{&quot;id&quot;:&quot;manage_menu&quot;,&quot;title&quot;:&quot;Manage&quot;,&quot;icon&quot;:&quot;users&quot;,&quot;avatar_shape&quot;:&quot;rect&quot;,&quot;link&quot;:&quot;/p2402802/clinique_vet_sae_s3/activity&quot;,&quot;is_active&quot;:false,&quot;items&quot;:[{&quot;id&quot;:&quot;activity&quot;,&quot;title&quot;:&quot;Activity&quot;,&quot;link&quot;:&quot;/p2402802/clinique_vet_sae_s3/activity&quot;,&quot;link_classes&quot;:&quot;shortcuts-project-activity&quot;,&quot;is_active&quot;:false},{&quot;id&quot;:&quot;members&quot;,&quot;title&quot;:&quot;Members&quot;,&quot;link&quot;:&quot;/p2402802/clinique_vet_sae_s3/-/project_members&quot;,&quot;is_active&quot;:false},{&quot;id&quot;:&quot;labels&quot;,&quot;title&quot;:&quot;Labels&quot;,&quot;link&quot;:&quot;/p2402802/clinique_vet_sae_s3/-/labels&quot;,&quot;is_active&quot;:false}],&quot;separated&quot;:false},{&quot;id&quot;:&quot;plan_menu&quot;,&quot;title&quot;:&quot;Plan&quot;,&quot;icon&quot;:&quot;planning&quot;,&quot;avatar_shape&quot;:&quot;rect&quot;,&quot;link&quot;:&quot;/p2402802/clinique_vet_sae_s3/-/issues&quot;,&quot;is_active&quot;:false,&quot;items&quot;:[{&quot;id&quot;:&quot;project_issue_list&quot;,&quot;title&quot;:&quot;Issues&quot;,&quot;link&quot;:&quot;/p2402802/clinique_vet_sae_s3/-/issues&quot;,&quot;link_classes&quot;:&quot;shortcuts-issues has-sub-items&quot;,&quot;pill_count_field&quot;:&quot;openIssuesCount&quot;,&quot;pill_count_dynamic&quot;:false,&quot;is_active&quot;:false},{&quot;id&quot;:&quot;boards&quot;,&quot;title&quot;:&quot;Issue boards&quot;,&quot;link&quot;:&quot;/p2402802/clinique_vet_sae_s3/-/boards&quot;,&quot;link_classes&quot;:&quot;shortcuts-issue-boards&quot;,&quot;is_active&quot;:false},{&quot;id&quot;:&quot;milestones&quot;,&quot;title&quot;:&quot;Milestones&quot;,&quot;link&quot;:&quot;/p2402802/clinique_vet_sae_s3/-/milestones&quot;,&quot;is_active&quot;:false},{&quot;id&quot;:&quot;project_wiki&quot;,&quot;title&quot;:&quot;Wiki&quot;,&quot;link&quot;:&quot;/p2402802/clinique_vet_sae_s3/-/wikis/home&quot;,&quot;link_classes&quot;:&quot;shortcuts-wiki&quot;,&quot;is_active&quot;:false}],&quot;separated&quot;:false},{&quot;id&quot;:&quot;code_menu&quot;,&quot;title&quot;:&quot;Code&quot;,&quot;icon&quot;:&quot;code&quot;,&quot;avatar_shape&quot;:&quot;rect&quot;,&quot;link&quot;:&quot;/p2402802/clinique_vet_sae_s3/-/merge_requests&quot;,&quot;is_active&quot;:true,&quot;items&quot;:[{&quot;id&quot;:&quot;project_merge_request_list&quot;,&quot;title&quot;:&quot;Merge requests&quot;,&quot;link&quot;:&quot;/p2402802/clinique_vet_sae_s3/-/merge_requests&quot;,&quot;link_classes&quot;:&quot;shortcuts-merge_requests&quot;,&quot;pill_count_field&quot;:&quot;openMergeRequestsCount&quot;,&quot;pill_count_dynamic&quot;:false,&quot;is_active&quot;:false},{&quot;id&quot;:&quot;files&quot;,&quot;title&quot;:&quot;Repository&quot;,&quot;link&quot;:&quot;/p2402802/clinique_vet_sae_s3/-/tree/90160f0e39cedabce99fb5fff7d94c7459cb4737&quot;,&quot;link_classes&quot;:&quot;shortcuts-tree&quot;,&quot;is_active&quot;:true},{&quot;id&quot;:&quot;branches&quot;,&quot;title&quot;:&quot;Branches&quot;,&quot;link&quot;:&quot;/p2402802/clinique_vet_sae_s3/-/branches&quot;,&quot;is_active&quot;:false},{&quot;id&quot;:&quot;commits&quot;,&quot;title&quot;:&quot;Commits&quot;,&quot;link&quot;:&quot;/p2402802/clinique_vet_sae_s3/-/commits/90160f0e39cedabce99fb5fff7d94c7459cb4737&quot;,&quot;link_classes&quot;:&quot;shortcuts-commits&quot;,&quot;is_active&quot;:false},{&quot;id&quot;:&quot;tags&quot;,&quot;title&quot;:&quot;Tags&quot;,&quot;link&quot;:&quot;/p2402802/clinique_vet_sae_s3/-/tags&quot;,&quot;is_active&quot;:false},{&quot;id&quot;:&quot;graphs&quot;,&quot;title&quot;:&quot;Repository graph&quot;,&quot;link&quot;:&quot;/p2402802/clinique_vet_sae_s3/-/network/90160f0e39cedabce99fb5fff7d94c7459cb4737&quot;,&quot;link_classes&quot;:&quot;shortcuts-network&quot;,&quot;is_active&quot;:false},{&quot;id&quot;:&quot;compare&quot;,&quot;title&quot;:&quot;Compare revisions&quot;,&quot;link&quot;:&quot;/p2402802/clinique_vet_sae_s3/-/compare?from=main\u0026to=90160f0e39cedabce99fb5fff7d94c7459cb4737&quot;,&quot;is_active&quot;:false},{&quot;id&quot;:&quot;project_snippets&quot;,&quot;title&quot;:&quot;Snippets&quot;,&quot;link&quot;:&quot;/p2402802/clinique_vet_sae_s3/-/snippets&quot;,&quot;link_classes&quot;:&quot;shortcuts-snippets&quot;,&quot;is_active&quot;:false}],&quot;separated&quot;:false},{&quot;id&quot;:&quot;build_menu&quot;,&quot;title&quot;:&quot;Build&quot;,&quot;icon&quot;:&quot;rocket&quot;,&quot;avatar_shape&quot;:&quot;rect&quot;,&quot;link&quot;:&quot;/p2402802/clinique_vet_sae_s3/-/pipelines&quot;,&quot;is_active&quot;:false,&quot;items&quot;:[{&quot;id&quot;:&quot;pipelines&quot;,&quot;title&quot;:&quot;Pipelines&quot;,&quot;link&quot;:&quot;/p2402802/clinique_vet_sae_s3/-/pipelines&quot;,&quot;link_classes&quot;:&quot;shortcuts-pipelines&quot;,&quot;is_active&quot;:false},{&quot;id&quot;:&quot;jobs&quot;,&quot;title&quot;:&quot;Jobs&quot;,&quot;link&quot;:&quot;/p2402802/clinique_vet_sae_s3/-/jobs&quot;,&quot;link_classes&quot;:&quot;shortcuts-builds&quot;,&quot;is_active&quot;:false},{&quot;id&quot;:&quot;pipelines_editor&quot;,&quot;title&quot;:&quot;Pipeline editor&quot;,&quot;link&quot;:&quot;/p2402802/clinique_vet_sae_s3/-/ci/editor?branch_name=90160f0e39cedabce99fb5fff7d94c7459cb4737&quot;,&quot;is_active&quot;:false},{&quot;id&quot;:&quot;pipeline_schedules&quot;,&quot;title&quot;:&quot;Pipeline schedules&quot;,&quot;link&quot;:&quot;/p2402802/clinique_vet_sae_s3/-/pipeline_schedules&quot;,&quot;link_classes&quot;:&quot;shortcuts-builds&quot;,&quot;is_active&quot;:false},{&quot;id&quot;:&quot;artifacts&quot;,&quot;title&quot;:&quot;Artifacts&quot;,&quot;link&quot;:&quot;/p2402802/clinique_vet_sae_s3/-/artifacts&quot;,&quot;link_classes&quot;:&quot;shortcuts-builds&quot;,&quot;is_active&quot;:false}],&quot;separated&quot;:false},{&quot;id&quot;:&quot;secure_menu&quot;,&quot;title&quot;:&quot;Secure&quot;,&quot;icon&quot;:&quot;shield&quot;,&quot;avatar_shape&quot;:&quot;rect&quot;,&quot;link&quot;:&quot;/p2402802/clinique_vet_sae_s3/-/security/configuration&quot;,&quot;is_active&quot;:false,&quot;items&quot;:[{&quot;id&quot;:&quot;configuration&quot;,&quot;title&quot;:&quot;Security configuration&quot;,&quot;link&quot;:&quot;/p2402802/clinique_vet_sae_s3/-/security/configuration&quot;,&quot;is_active&quot;:false}],&quot;separated&quot;:false},{&quot;id&quot;:&quot;deploy_menu&quot;,&quot;title&quot;:&quot;Deploy&quot;,&quot;icon&quot;:&quot;deployments&quot;,&quot;avatar_shape&quot;:&quot;rect&quot;,&quot;link&quot;:&quot;/p2402802/clinique_vet_sae_s3/-/releases&quot;,&quot;is_active&quot;:false,&quot;items&quot;:[{&quot;id&quot;:&quot;releases&quot;,&quot;title&quot;:&quot;Releases&quot;,&quot;link&quot;:&quot;/p2402802/clinique_vet_sae_s3/-/releases&quot;,&quot;link_classes&quot;:&quot;shortcuts-deployments-releases&quot;,&quot;is_active&quot;:false},{&quot;id&quot;:&quot;feature_flags&quot;,&quot;title&quot;:&quot;Feature flags&quot;,&quot;link&quot;:&quot;/p2402802/clinique_vet_sae_s3/-/feature_flags&quot;,&quot;link_classes&quot;:&quot;shortcuts-feature-flags&quot;,&quot;is_active&quot;:false},{&quot;id&quot;:&quot;packages_registry&quot;,&quot;title&quot;:&quot;Package registry&quot;,&quot;link&quot;:&quot;/p2402802/clinique_vet_sae_s3/-/packages&quot;,&quot;link_classes&quot;:&quot;shortcuts-container-registry&quot;,&quot;is_active&quot;:false},{&quot;id&quot;:&quot;container_registry&quot;,&quot;title&quot;:&quot;Container registry&quot;,&quot;link&quot;:&quot;/p2402802/clinique_vet_sae_s3/container_registry&quot;,&quot;is_active&quot;:false},{&quot;id&quot;:&quot;model_registry&quot;,&quot;title&quot;:&quot;Model registry&quot;,&quot;link&quot;:&quot;/p2402802/clinique_vet_sae_s3/-/ml/models&quot;,&quot;is_active&quot;:false}],&quot;separated&quot;:false},{&quot;id&quot;:&quot;operations_menu&quot;,&quot;title&quot;:&quot;Operate&quot;,&quot;icon&quot;:&quot;cloud-pod&quot;,&quot;avatar_shape&quot;:&quot;rect&quot;,&quot;link&quot;:&quot;/p2402802/clinique_vet_sae_s3/-/environments&quot;,&quot;is_active&quot;:false,&quot;items&quot;:[{&quot;id&quot;:&quot;environments&quot;,&quot;title&quot;:&quot;Environments&quot;,&quot;link&quot;:&quot;/p2402802/clinique_vet_sae_s3/-/environments&quot;,&quot;link_classes&quot;:&quot;shortcuts-environments&quot;,&quot;is_active&quot;:false},{&quot;id&quot;:&quot;kubernetes&quot;,&quot;title&quot;:&quot;Kubernetes clusters&quot;,&quot;link&quot;:&quot;/p2402802/clinique_vet_sae_s3/-/clusters&quot;,&quot;link_classes&quot;:&quot;shortcuts-kubernetes&quot;,&quot;is_active&quot;:false},{&quot;id&quot;:&quot;terraform_states&quot;,&quot;title&quot;:&quot;Terraform states&quot;,&quot;link&quot;:&quot;/p2402802/clinique_vet_sae_s3/-/terraform&quot;,&quot;is_active&quot;:false},{&quot;id&quot;:&quot;infrastructure_registry&quot;,&quot;title&quot;:&quot;Terraform modules&quot;,&quot;link&quot;:&quot;/p2402802/clinique_vet_sae_s3/-/terraform_module_registry&quot;,&quot;is_active&quot;:false}],&quot;separated&quot;:false},{&quot;id&quot;:&quot;monitor_menu&quot;,&quot;title&quot;:&quot;Monitor&quot;,&quot;icon&quot;:&quot;monitor&quot;,&quot;avatar_shape&quot;:&quot;rect&quot;,&quot;link&quot;:&quot;/p2402802/clinique_vet_sae_s3/-/error_tracking&quot;,&quot;is_active&quot;:false,&quot;items&quot;:[{&quot;id&quot;:&quot;error_tracking&quot;,&quot;title&quot;:&quot;Error Tracking&quot;,&quot;link&quot;:&quot;/p2402802/clinique_vet_sae_s3/-/error_tracking&quot;,&quot;is_active&quot;:false},{&quot;id&quot;:&quot;alert_management&quot;,&quot;title&quot;:&quot;Alerts&quot;,&quot;link&quot;:&quot;/p2402802/clinique_vet_sae_s3/-/alert_management&quot;,&quot;is_active&quot;:false},{&quot;id&quot;:&quot;incidents&quot;,&quot;title&quot;:&quot;Incidents&quot;,&quot;link&quot;:&quot;/p2402802/clinique_vet_sae_s3/-/incidents&quot;,&quot;is_active&quot;:false}],&quot;separated&quot;:false},{&quot;id&quot;:&quot;analyze_menu&quot;,&quot;title&quot;:&quot;Analyze&quot;,&quot;icon&quot;:&quot;chart&quot;,&quot;avatar_shape&quot;:&quot;rect&quot;,&quot;link&quot;:&quot;/p2402802/clinique_vet_sae_s3/-/value_stream_analytics&quot;,&quot;is_active&quot;:false,&quot;items&quot;:[{&quot;id&quot;:&quot;cycle_analytics&quot;,&quot;title&quot;:&quot;Value stream analytics&quot;,&quot;link&quot;:&quot;/p2402802/clinique_vet_sae_s3/-/value_stream_analytics&quot;,&quot;link_classes&quot;:&quot;shortcuts-project-cycle-analytics&quot;,&quot;is_active&quot;:false},{&quot;id&quot;:&quot;contributors&quot;,&quot;title&quot;:&quot;Contributor analytics&quot;,&quot;link&quot;:&quot;/p2402802/clinique_vet_sae_s3/-/graphs/90160f0e39cedabce99fb5fff7d94c7459cb4737&quot;,&quot;is_active&quot;:false},{&quot;id&quot;:&quot;ci_cd_analytics&quot;,&quot;title&quot;:&quot;CI/CD analytics&quot;,&quot;link&quot;:&quot;/p2402802/clinique_vet_sae_s3/-/pipelines/charts&quot;,&quot;is_active&quot;:false},{&quot;id&quot;:&quot;repository_analytics&quot;,&quot;title&quot;:&quot;Repository analytics&quot;,&quot;link&quot;:&quot;/p2402802/clinique_vet_sae_s3/-/graphs/90160f0e39cedabce99fb5fff7d94c7459cb4737/charts&quot;,&quot;link_classes&quot;:&quot;shortcuts-repository-charts&quot;,&quot;is_active&quot;:false},{&quot;id&quot;:&quot;model_experiments&quot;,&quot;title&quot;:&quot;Model experiments&quot;,&quot;link&quot;:&quot;/p2402802/clinique_vet_sae_s3/-/ml/experiments&quot;,&quot;is_active&quot;:false}],&quot;separated&quot;:false}],&quot;current_context_header&quot;:&quot;Project&quot;,&quot;university_path&quot;:&quot;https://university.gitlab.com&quot;,&quot;support_path&quot;:&quot;https://forge.univ-lyon1.fr/EMMANUEL.COQUERY/forge/wikis/FAQ&quot;,&quot;docs_path&quot;:&quot;/help/docs&quot;,&quot;display_whats_new&quot;:true,&quot;show_version_check&quot;:false,&quot;search&quot;:{&quot;search_path&quot;:&quot;/search&quot;,&quot;issues_path&quot;:&quot;/dashboard/issues&quot;,&quot;mr_path&quot;:&quot;/dashboard/merge_requests&quot;,&quot;autocomplete_path&quot;:&quot;/search/autocomplete&quot;,&quot;settings_path&quot;:&quot;/search/settings&quot;,&quot;search_context&quot;:{&quot;project&quot;:{&quot;id&quot;:41029,&quot;name&quot;:&quot;Clinique_Vet_Sae_S3&quot;},&quot;project_metadata&quot;:{&quot;mr_path&quot;:&quot;/p2402802/clinique_vet_sae_s3/-/merge_requests?assignee_username=p2303777&quot;,&quot;issues_path&quot;:&quot;/p2402802/clinique_vet_sae_s3/-/issues&quot;},&quot;code_search&quot;:true,&quot;ref&quot;:&quot;90160f0e39cedabce99fb5fff7d94c7459cb4737&quot;,&quot;scope&quot;:null,&quot;for_snippets&quot;:null}},&quot;panel_type&quot;:&quot;project&quot;,&quot;shortcut_links&quot;:[{&quot;title&quot;:&quot;Milestones&quot;,&quot;href&quot;:&quot;/dashboard/milestones&quot;,&quot;css_class&quot;:&quot;dashboard-shortcuts-milestones&quot;},{&quot;title&quot;:&quot;Snippets&quot;,&quot;href&quot;:&quot;/dashboard/snippets&quot;,&quot;css_class&quot;:&quot;dashboard-shortcuts-snippets&quot;},{&quot;title&quot;:&quot;Activity&quot;,&quot;href&quot;:&quot;/dashboard/activity&quot;,&quot;css_class&quot;:&quot;dashboard-shortcuts-activity&quot;},{&quot;title&quot;:&quot;Groups&quot;,&quot;href&quot;:&quot;/dashboard/groups&quot;,&quot;css_class&quot;:&quot;dashboard-shortcuts-groups&quot;},{&quot;title&quot;:&quot;Projects&quot;,&quot;href&quot;:&quot;/dashboard/projects&quot;,&quot;css_class&quot;:&quot;dashboard-shortcuts-projects&quot;},{&quot;title&quot;:&quot;Create a new issue&quot;,&quot;href&quot;:&quot;/p2402802/clinique_vet_sae_s3/-/issues/new&quot;,&quot;css_class&quot;:&quot;shortcuts-new-issue&quot;}],&quot;terms&quot;:null,&quot;is_admin&quot;:false,&quot;name&quot;:&quot;MISTOIHI SAMIA p2303777&quot;,&quot;username&quot;:&quot;p2303777&quot;,&quot;admin_url&quot;:&quot;/admin&quot;,&quot;admin_mode&quot;:{&quot;admin_mode_feature_enabled&quot;:false,&quot;admin_mode_active&quot;:false,&quot;enter_admin_mode_url&quot;:&quot;/admin/session/new&quot;,&quot;leave_admin_mode_url&quot;:&quot;/admin/session/destroy&quot;,&quot;user_is_admin&quot;:false},&quot;avatar_url&quot;:&quot;https://secure.gravatar.com/avatar/7b5c022529d086628f975a6d38da166b0c0fb7adf8f31d5cf2b94c86a1817cb1?s=80\u0026d=identicon&quot;,&quot;has_link_to_profile&quot;:true,&quot;link_to_profile&quot;:&quot;/p2303777&quot;,&quot;logo_url&quot;:null,&quot;status&quot;:{&quot;can_update&quot;:true,&quot;busy&quot;:null,&quot;customized&quot;:null,&quot;availability&quot;:&quot;&quot;,&quot;emoji&quot;:null,&quot;message_html&quot;:null,&quot;message&quot;:null,&quot;clear_after&quot;:null},&quot;settings&quot;:{&quot;has_settings&quot;:true,&quot;profile_path&quot;:&quot;/-/user_settings/profile&quot;,&quot;profile_preferences_path&quot;:&quot;/-/profile/preferences&quot;},&quot;user_counts&quot;:{&quot;assigned_issues&quot;:0,&quot;assigned_merge_requests&quot;:0,&quot;review_requested_merge_requests&quot;:0,&quot;todos&quot;:0,&quot;last_update&quot;:1772278678788},&quot;can_sign_out&quot;:true,&quot;sign_out_link&quot;:&quot;/users/sign_out&quot;,&quot;issues_dashboard_path&quot;:&quot;/dashboard/issues?assignee_username=p2303777&quot;,&quot;merge_request_dashboard_path&quot;:&quot;/dashboard/merge_requests&quot;,&quot;todos_dashboard_path&quot;:&quot;/dashboard/todos&quot;,&quot;create_new_menu_groups&quot;:[{&quot;name&quot;:&quot;In this project&quot;,&quot;items&quot;:[{&quot;text&quot;:&quot;New issue&quot;,&quot;href&quot;:&quot;/p2402802/clinique_vet_sae_s3/-/issues/new&quot;,&quot;component&quot;:&quot;create_new_work_item_modal&quot;,&quot;extraAttrs&quot;:{&quot;data-track-label&quot;:&quot;new_issue&quot;,&quot;data-track-action&quot;:&quot;click_link&quot;,&quot;data-track-property&quot;:&quot;nav_create_menu&quot;,&quot;data-testid&quot;:&quot;create_menu_item&quot;,&quot;data-qa-create-menu-item&quot;:&quot;new_issue&quot;}},{&quot;text&quot;:&quot;New merge request&quot;,&quot;href&quot;:&quot;/p2402802/clinique_vet_sae_s3/-/merge_requests/new&quot;,&quot;component&quot;:null,&quot;extraAttrs&quot;:{&quot;data-track-label&quot;:&quot;new_mr&quot;,&quot;data-track-action&quot;:&quot;click_link&quot;,&quot;data-track-property&quot;:&quot;nav_create_menu&quot;,&quot;data-testid&quot;:&quot;create_menu_item&quot;,&quot;data-qa-create-menu-item&quot;:&quot;new_mr&quot;}},{&quot;text&quot;:&quot;New snippet&quot;,&quot;href&quot;:&quot;/p2402802/clinique_vet_sae_s3/-/snippets/new&quot;,&quot;component&quot;:null,&quot;extraAttrs&quot;:{&quot;data-track-label&quot;:&quot;new_snippet&quot;,&quot;data-track-action&quot;:&quot;click_link&quot;,&quot;data-track-property&quot;:&quot;nav_create_menu&quot;,&quot;data-testid&quot;:&quot;create_menu_item&quot;,&quot;data-qa-create-menu-item&quot;:&quot;new_snippet&quot;}}]},{&quot;name&quot;:&quot;In GitLab&quot;,&quot;items&quot;:[{&quot;text&quot;:&quot;New project/repository&quot;,&quot;href&quot;:&quot;/projects/new&quot;,&quot;component&quot;:null,&quot;extraAttrs&quot;:{&quot;data-track-label&quot;:&quot;general_new_project&quot;,&quot;data-track-action&quot;:&quot;click_link&quot;,&quot;data-track-property&quot;:&quot;nav_create_menu&quot;,&quot;data-testid&quot;:&quot;create_menu_item&quot;,&quot;data-qa-create-menu-item&quot;:&quot;general_new_project&quot;}},{&quot;text&quot;:&quot;New group&quot;,&quot;href&quot;:&quot;/groups/new&quot;,&quot;component&quot;:null,&quot;extraAttrs&quot;:{&quot;data-track-label&quot;:&quot;general_new_group&quot;,&quot;data-track-action&quot;:&quot;click_link&quot;,&quot;data-track-property&quot;:&quot;nav_create_menu&quot;,&quot;data-testid&quot;:&quot;create_menu_item&quot;,&quot;data-qa-create-menu-item&quot;:&quot;general_new_group&quot;}},{&quot;text&quot;:&quot;New snippet&quot;,&quot;href&quot;:&quot;/-/snippets/new&quot;,&quot;component&quot;:null,&quot;extraAttrs&quot;:{&quot;data-track-label&quot;:&quot;general_new_snippet&quot;,&quot;data-track-action&quot;:&quot;click_link&quot;,&quot;data-track-property&quot;:&quot;nav_create_menu&quot;,&quot;data-testid&quot;:&quot;create_menu_item&quot;,&quot;data-qa-create-menu-item&quot;:&quot;general_new_snippet&quot;}}]}],&quot;projects_path&quot;:&quot;/dashboard/projects&quot;,&quot;groups_path&quot;:&quot;/dashboard/groups&quot;,&quot;gitlab_com_but_not_canary&quot;:false,&quot;gitlab_com_and_canary&quot;:false,&quot;canary_toggle_com_url&quot;:&quot;https://next.gitlab.com&quot;,&quot;current_context&quot;:{&quot;namespace&quot;:&quot;projects&quot;,&quot;item&quot;:{&quot;id&quot;:41029,&quot;name&quot;:&quot;Clinique_Vet_Sae_S3&quot;,&quot;namespace&quot;:&quot;FAYT ETHAN p2402802 / Clinique_Vet_Sae_S3&quot;,&quot;fullPath&quot;:&quot;p2402802/clinique_vet_sae_s3&quot;,&quot;webUrl&quot;:&quot;/p2402802/clinique_vet_sae_s3&quot;,&quot;avatarUrl&quot;:null}},&quot;pinned_items&quot;:[&quot;project_issue_list&quot;,&quot;project_merge_request_list&quot;],&quot;update_pins_url&quot;:&quot;/-/users/pins&quot;,&quot;is_impersonating&quot;:false,&quot;stop_impersonation_path&quot;:&quot;/admin/impersonation&quot;,&quot;track_visits_path&quot;:&quot;/-/track_namespace_visits&quot;,&quot;work_items&quot;:{&quot;full_path&quot;:&quot;p2402802/clinique_vet_sae_s3&quot;,&quot;has_issuable_health_status_feature&quot;:&quot;false&quot;,&quot;issues_list_path&quot;:&quot;/p2402802/clinique_vet_sae_s3/-/issues&quot;,&quot;labels_manage_path&quot;:&quot;/p2402802/clinique_vet_sae_s3/-/labels&quot;,&quot;can_admin_label&quot;:&quot;true&quot;,&quot;has_issue_weights_feature&quot;:&quot;false&quot;,&quot;has_iterations_feature&quot;:&quot;false&quot;,&quot;work_item_planning_view_enabled&quot;:&quot;false&quot;},&quot;has_multiple_organizations&quot;:false}"></aside>


<div class="panels-container gl-flex gl-gap-3">
<div class="content-panels gl-flex-1 gl-w-full gl-flex gl-gap-3 gl-relative js-content-panels gl-@container/content-panels">
<div class="js-static-panel static-panel content-wrapper gl-relative paneled-view gl-flex-1 gl-overflow-y-auto gl-bg-default" id="static-panel-portal">
<div class="panel-header">
<div class="broadcast-wrapper">



</div>
<div class="top-bar-fixed container-fluid gl-rounded-t-lg gl-sticky gl-top-0 gl-left-0 gl-mx-0 gl-w-full" data-testid="top-bar">
<div class="top-bar-container gl-flex gl-items-center gl-gap-2">
<div class="gl-grow gl-basis-0 gl-flex gl-items-center gl-justify-start gl-gap-3">
<script type="application/ld+json">
{"@context":"https://schema.org","@type":"BreadcrumbList","itemListElement":[{"@type":"ListItem","position":1,"name":"FAYT ETHAN p2402802","item":"https://forge.univ-lyon1.fr/p2402802"},{"@type":"ListItem","position":2,"name":"Clinique_Vet_Sae_S3","item":"https://forge.univ-lyon1.fr/p2402802/clinique_vet_sae_s3"},{"@type":"ListItem","position":3,"name":"Repository","item":"https://forge.univ-lyon1.fr/p2402802/clinique_vet_sae_s3/-/blob/90160f0e39cedabce99fb5fff7d94c7459cb4737/test_bdd.php"}]}


</script>
<div data-testid="breadcrumb-links" id="js-vue-page-breadcrumbs-wrapper">
<div data-breadcrumbs-json="[{&quot;text&quot;:&quot;FAYT ETHAN p2402802&quot;,&quot;href&quot;:&quot;/p2402802&quot;,&quot;avatarPath&quot;:null},{&quot;text&quot;:&quot;Clinique_Vet_Sae_S3&quot;,&quot;href&quot;:&quot;/p2402802/clinique_vet_sae_s3&quot;,&quot;avatarPath&quot;:null},{&quot;text&quot;:&quot;Repository&quot;,&quot;href&quot;:&quot;/p2402802/clinique_vet_sae_s3/-/blob/90160f0e39cedabce99fb5fff7d94c7459cb4737/test_bdd.php&quot;,&quot;avatarPath&quot;:null}]" id="js-vue-page-breadcrumbs"></div>
<div id="js-injected-page-breadcrumbs"></div>
<div id="js-page-breadcrumbs-extra"></div>
</div>


<div id="js-work-item-feedback"></div>

</div>

</div>
</div>

</div>
<div class="panel-content">
<div class="panel-content-inner js-static-panel-inner">
<div class="alert-wrapper alert-wrapper-top-space gl-flex gl-flex-col gl-gap-3 container-fluid container-limited">


























</div>

<div class="container-fluid container-limited project-highlight-puc">
<main class="content gl-@container/panel gl-pb-3" id="content-body" itemscope itemtype="http://schema.org/SoftwareSourceCode">
<div id="js-drawer-container"></div>
<div class="flash-container flash-container-page sticky" data-testid="flash-container">
<div id="js-global-alerts"></div>
</div>







<div class="js-signature-container" data-signatures-path="/p2402802/clinique_vet_sae_s3/-/commits/612d009c9f4f932833cfe0fddf47dd4461712db7/signatures?limit=1"></div>
<div class="gl-alert gl-mt-3 gl-alert-success" role="alert">
<div class="gl-alert-icon-container">
<svg class="s16 gl-alert-icon gl-alert-icon-no-title" data-testid="check-circle-icon"><use href="/assets/icons-dafe78f1f5f3f39844d40e6211b4b6b2b89533b96324c26e6ca12cfd6cf1b0ca.svg#check-circle"></use></svg>
</div>
<button class="gl-button btn btn-icon btn-sm btn-default btn-default-tertiary js-close gl-dismiss-btn js-close-banner" aria-label="Dismiss" type="button"><svg class="s16 gl-icon gl-button-icon " data-testid="close-icon"><use href="/assets/icons-dafe78f1f5f3f39844d40e6211b4b6b2b89533b96324c26e6ca12cfd6cf1b0ca.svg#close"></use></svg>

</button>
<div class="gl-alert-content" role="alert">
<div class="gl-alert-body">
<span>You pushed to</span>
<strong class="gl-inline-flex gl-max-w-1/2" data-toggle="tooltip" title="correction">
<a class="ref-name gl-truncate" href="/p2402802/clinique_vet_sae_s3/-/commits/correction">correction</a>
</strong>
<span class="gl-ml-1"><button class="gl-button btn btn-icon btn-sm btn-default btn-default-tertiary " title="Copy branch name" aria-label="Copy branch name" aria-live="polite" data-toggle="tooltip" data-placement="bottom" data-container="body" data-html="true" data-variant="default" data-category="tertiary" data-size="small" data-clipboard-text="correction" type="button"><svg class="s16 gl-icon gl-button-icon " data-testid="copy-to-clipboard-icon"><use href="/assets/icons-dafe78f1f5f3f39844d40e6211b4b6b2b89533b96324c26e6ca12cfd6cf1b0ca.svg#copy-to-clipboard"></use></svg>

</button></span>
<time class="js-timeago" title="Feb 28, 2026 11:37am" datetime="2026-02-28T11:37:46Z" tabindex="0" aria-label="Feb 28, 2026 11:37am" data-toggle="tooltip" data-placement="top" data-container="body">Feb 28, 2026</time>

</div>
<div class="gl-alert-actions">
<a data-testid="create-merge-request-button" class="gl-button btn btn-md btn-confirm " href="/p2402802/clinique_vet_sae_s3/-/merge_requests/new?merge_request%5Bsource_branch%5D=correction"><span class="gl-button-text">
Create merge request

</span>

</a>
</div>
</div>
</div>

<div class="tree-holder gl-pt-5" id="tree-holder">
<div data-blob-path="test_bdd.php" data-breadcrumbs-can-collaborate="true" data-breadcrumbs-can-edit-tree="false" data-breadcrumbs-can-push-code="true" data-breadcrumbs-can-push-to-branch="true" data-breadcrumbs-fork-new-blob-path="/p2402802/clinique_vet_sae_s3/-/forks?continue%5Bnotice%5D=You%27re+not+allowed+to+make+changes+to+this+project+directly.+A+fork+of+this+project+has+been+created+that+you+can+make+changes+in%2C+so+you+can+submit+a+merge+request.&amp;continue%5Bnotice_now%5D=You%27re+not+allowed+to+make+changes+to+this+project+directly.+A+fork+of+this+project+is+being+created+that+you+can+make+changes+in%2C+so+you+can+submit+a+merge+request.&amp;continue%5Bto%5D=%2Fp2402802%2Fclinique_vet_sae_s3%2F-%2Fnew%2F90160f0e39cedabce99fb5fff7d94c7459cb4737%2Ftest_bdd.php&amp;namespace_key=37112" data-breadcrumbs-fork-new-directory-path="/p2402802/clinique_vet_sae_s3/-/forks?continue%5Bnotice%5D=You%27re+not+allowed+to+make+changes+to+this+project+directly.+A+fork+of+this+project+has+been+created+that+you+can+make+changes+in%2C+so+you+can+submit+a+merge+request.+Try+to+create+a+new+directory+again.&amp;continue%5Bnotice_now%5D=You%27re+not+allowed+to+make+changes+to+this+project+directly.+A+fork+of+this+project+is+being+created+that+you+can+make+changes+in%2C+so+you+can+submit+a+merge+request.&amp;continue%5Bto%5D=%2Fp2402802%2Fclinique_vet_sae_s3%2F-%2Fblob%2F90160f0e39cedabce99fb5fff7d94c7459cb4737%2Ftest_bdd.php&amp;namespace_key=37112" data-breadcrumbs-fork-upload-blob-path="/p2402802/clinique_vet_sae_s3/-/forks?continue%5Bnotice%5D=You%27re+not+allowed+to+make+changes+to+this+project+directly.+A+fork+of+this+project+has+been+created+that+you+can+make+changes+in%2C+so+you+can+submit+a+merge+request.+Try+to+upload+a+file+again.&amp;continue%5Bnotice_now%5D=You%27re+not+allowed+to+make+changes+to+this+project+directly.+A+fork+of+this+project+is+being+created+that+you+can+make+changes+in%2C+so+you+can+submit+a+merge+request.&amp;continue%5Bto%5D=%2Fp2402802%2Fclinique_vet_sae_s3%2F-%2Fblob%2F90160f0e39cedabce99fb5fff7d94c7459cb4737%2Ftest_bdd.php&amp;namespace_key=37112" data-breadcrumbs-new-blob-path="/p2402802/clinique_vet_sae_s3/-/new/90160f0e39cedabce99fb5fff7d94c7459cb4737" data-breadcrumbs-new-branch-path="/p2402802/clinique_vet_sae_s3/-/branches/new" data-breadcrumbs-new-dir-path="/p2402802/clinique_vet_sae_s3/-/create_dir/90160f0e39cedabce99fb5fff7d94c7459cb4737" data-breadcrumbs-new-tag-path="/p2402802/clinique_vet_sae_s3/-/tags/new" data-breadcrumbs-upload-path="/p2402802/clinique_vet_sae_s3/-/create/90160f0e39cedabce99fb5fff7d94c7459cb4737" data-download-links="[{&quot;text&quot;:&quot;zip&quot;,&quot;path&quot;:&quot;/p2402802/clinique_vet_sae_s3/-/archive/90160f0e39cedabce99fb5fff7d94c7459cb4737/clinique_vet_sae_s3-90160f0e39cedabce99fb5fff7d94c7459cb4737.zip&quot;},{&quot;text&quot;:&quot;tar.gz&quot;,&quot;path&quot;:&quot;/p2402802/clinique_vet_sae_s3/-/archive/90160f0e39cedabce99fb5fff7d94c7459cb4737/clinique_vet_sae_s3-90160f0e39cedabce99fb5fff7d94c7459cb4737.tar.gz&quot;},{&quot;text&quot;:&quot;tar.bz2&quot;,&quot;path&quot;:&quot;/p2402802/clinique_vet_sae_s3/-/archive/90160f0e39cedabce99fb5fff7d94c7459cb4737/clinique_vet_sae_s3-90160f0e39cedabce99fb5fff7d94c7459cb4737.tar.bz2&quot;},{&quot;text&quot;:&quot;tar&quot;,&quot;path&quot;:&quot;/p2402802/clinique_vet_sae_s3/-/archive/90160f0e39cedabce99fb5fff7d94c7459cb4737/clinique_vet_sae_s3-90160f0e39cedabce99fb5fff7d94c7459cb4737.tar&quot;}]" data-escaped-ref="90160f0e39cedabce99fb5fff7d94c7459cb4737" data-history-link="/p2402802/clinique_vet_sae_s3/-/commits/90160f0e39cedabce99fb5fff7d94c7459cb4737" data-http-url="https://forge.univ-lyon1.fr/p2402802/clinique_vet_sae_s3.git" data-project-id="41029" data-project-path="p2402802/clinique_vet_sae_s3" data-project-root-path="/p2402802/clinique_vet_sae_s3" data-project-short-path="clinique_vet_sae_s3" data-ref="90160f0e39cedabce99fb5fff7d94c7459cb4737" data-ref-type="" data-root-ref="main" data-ssh-url="git@forge.univ-lyon1.fr:p2402802/clinique_vet_sae_s3.git" data-web-ide-button-default-branch="main" data-web-ide-button-options="{&quot;project_path&quot;:&quot;p2402802/clinique_vet_sae_s3&quot;,&quot;ref&quot;:&quot;90160f0e39cedabce99fb5fff7d94c7459cb4737&quot;,&quot;is_fork&quot;:false,&quot;needs_to_fork&quot;:false,&quot;gitpod_enabled&quot;:false,&quot;is_blob&quot;:true,&quot;show_edit_button&quot;:true,&quot;show_web_ide_button&quot;:true,&quot;show_gitpod_button&quot;:false,&quot;show_pipeline_editor_button&quot;:false,&quot;web_ide_url&quot;:&quot;/-/ide/project/p2402802/clinique_vet_sae_s3/edit/90160f0e39cedabce99fb5fff7d94c7459cb4737/-/test_bdd.php&quot;,&quot;edit_url&quot;:&quot;/p2402802/clinique_vet_sae_s3/-/edit/90160f0e39cedabce99fb5fff7d94c7459cb4737/test_bdd.php&quot;,&quot;pipeline_editor_url&quot;:&quot;/p2402802/clinique_vet_sae_s3/-/ci/editor?branch_name=90160f0e39cedabce99fb5fff7d94c7459cb4737&quot;,&quot;gitpod_url&quot;:&quot;&quot;,&quot;user_preferences_gitpod_path&quot;:&quot;/-/profile/preferences#user_gitpod_enabled&quot;,&quot;user_profile_enable_gitpod_path&quot;:&quot;/-/user_settings/profile?user%5Bgitpod_enabled%5D=true&quot;,&quot;fork_path&quot;:&quot;/p2402802/clinique_vet_sae_s3/-/forks/new&quot;,&quot;fork_modal_id&quot;:&quot;modal-confirm-fork-edit&quot;}" data-xcode-url="" id="js-repository-blob-header-app"></div>
<div class="info-well">
<div data-history-link="/p2402802/clinique_vet_sae_s3/-/commits/90160f0e39cedabce99fb5fff7d94c7459cb4737" id="js-last-commit"></div>
<div class="gl-hidden @sm/panel:gl-block">

</div>
</div>
<div class="blob-content-holder js-per-page" data-blame-per-page="1000" id="blob-content-holder">
<div data-blob-path="test_bdd.php" data-can-download-code="true" data-escaped-ref="90160f0e39cedabce99fb5fff7d94c7459cb4737" data-full-name="FAYT ETHAN p2402802 / Clinique_Vet_Sae_S3" data-has-revs-file="false" data-original-branch="90160f0e39cedabce99fb5fff7d94c7459cb4737" data-project-path="p2402802/clinique_vet_sae_s3" data-ref-type="" data-resource-id="gid://gitlab/Project/41029" data-user-id="gid://gitlab/User/7475" id="js-view-blob-app">
<div class="gl-spinner-container" role="status"><span aria-hidden class="gl-spinner gl-spinner-md gl-spinner-dark !gl-align-text-bottom"></span><span class="gl-sr-only !gl-absolute">Loading</span>
</div>
</div>
</div>

</div>
<script>
//<![CDATA[
  window.gl = window.gl || {};
  window.gl.webIDEPath = '/-/ide/project/p2402802/clinique_vet_sae_s3/edit/90160f0e39cedabce99fb5fff7d94c7459cb4737/-/test_bdd.php'


//]]>
</script>
<div data-ambiguous="false" data-ref="90160f0e39cedabce99fb5fff7d94c7459cb4737" id="js-ambiguous-ref-modal"></div>

</main>
</div>

</div>

</div>
</div>
<div class="js-dynamic-panel paneled-view contextual-panel gl-@container/panel !gl-absolute gl-shadow-lg @xl/content-panels:gl-w-1/2 @xl/content-panels:gl-shadow-none @xl/content-panels:!gl-relative" id="contextual-panel-portal"></div>
</div>
</div>

</div>


<script>
//<![CDATA[
if ('loading' in HTMLImageElement.prototype) {
  document.querySelectorAll('img.lazy').forEach(img => {
    img.loading = 'lazy';
    let imgUrl = img.dataset.src;
    // Only adding width + height for avatars for now
    if (imgUrl.indexOf('/avatar/') > -1 && imgUrl.indexOf('?') === -1) {
      const targetWidth = img.getAttribute('width') || img.width;
      imgUrl += `?width=${targetWidth}`;
    }
    img.src = imgUrl;
    img.removeAttribute('data-src');
    img.classList.remove('lazy');
    img.classList.add('js-lazy-loaded');
    img.dataset.testid = 'js-lazy-loaded-content';
  });
}

//]]>
</script>
<script>
//<![CDATA[
gl = window.gl || {};
gl.experiments = {};


//]]>
</script>

</body>
</html>

>>>>>>> 35562c48b16a30a48d07fe83ac897c73ed2c9526
