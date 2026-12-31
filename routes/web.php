<?php

use App\Core\Route;

// Define routes (path, "Controller@method", name)
Route::get('/thankyou', 'FrontendController@thankYou', 'thankyou');
Route::get('/old-site/*', 'FrontendController@notfound', 'old-site');
Route::get('/', 'FrontendController@index', 'home');
// Route::get('/home-2', 'FrontendController@index', 'home2');
Route::get('/about', 'FrontendController@about', 'about');
Route::get('/our-clients', 'FrontendController@ourClients', 'our_clients');
Route::get('/clients', 'FrontendController@ourClients', 'clients');
Route::get('/author/madhavan-a', 'FrontendController@authorMadhavan', 'author.madhavan');
Route::get('/contact', 'FrontendController@contat', 'contact');
Route::post('/contact/submit', 'FrontendController@sendContactInformation', 'contact.submit');
Route::get('/blog', 'FrontendController@blogs', 'blogs');
Route::get('/blogs', 'FrontendController@blogs', 'blogs.plural');
Route::get('/blog/{path*}', 'FrontendController@blogRedirect', 'blog.redirect');
Route::get('/blogs/{path*}', 'FrontendController@blogRouter', 'blog.router.plural');
Route::get('/api/blogs/search', 'FrontendController@searchBlogs', 'api.blogs.search');
Route::get('/services', 'FrontendController@services', 'services');
Route::get('/social-media-marketing-agency-in-dubai', 'FrontendController@socialMediaMarketingDubai', 'socialmediamarketingdubai');
// Route::get('/digital-marketing-strategy-dubai', 'FrontendController@digitalMarketingStrategyDubai', 'digitalmarketingstrategydubai');
// Route::get('/customlayout-1', 'FrontendController@customlayout_1', 'customlayout_1');
// Route::get('/customlayout-2', 'FrontendController@customlayout_2', 'customlayout_2');
// Route::get('/ecommerce-new', 'FrontendController@ecommerce2', 'ecommerce2');

Route::get('/seo-services-in-dubai', 'FrontendController@seoServicesDubai', 'seoservicesdubai');
// Route::get('/seo-services-company-in-dubai', 'FrontendController@seoServicesCompanyDubai', 'seoservicescompanydubai');
Route::get('/ai-seo-agency-mumbai', 'FrontendController@aiSeoAgencyMumbai', 'aiseoagencymumbai');
Route::get('/seo-pricing-dubai', 'FrontendController@seoPricingDubai', 'seopricingdubai');
Route::get('/on-page-seo-dubai', 'FrontendController@onpageServicesDubai', 'onpageservicesdubai');
Route::get('/technical-seo-dubai', 'FrontendController@technicalSeoDubai', 'technicalseodubai');
Route::get('/off-page-seo-dubai', 'FrontendController@offPageSeoDubai', 'offpageseodubai');
Route::get('/keyword-research-dubai', 'FrontendController@keywordResearchDubai', 'keywordresearchdubai');
Route::get('/sitemap.xml', 'SitemapController@index', 'sitemap');
Route::get('/sitemap_index.xml', 'SitemapController@index', 'sitemap.index');
Route::get('/sitemap-index.xml', 'SitemapController@index', 'sitemap.index_hyphen');
Route::get('/page-sitemap.xml', 'SitemapController@pages', 'sitemap.pages');
Route::get('/pages-sitemap.xml', 'SitemapController@pages', 'sitemap.pages_plural');
Route::get('/post-sitemap.xml', 'SitemapController@blogs', 'sitemap.posts');
Route::get('/posts-sitemap.xml', 'SitemapController@blogs', 'sitemap.posts_plural');
Route::get('/blog-sitemap.xml', 'SitemapController@blogs', 'sitemap.blogs_alias');
Route::get('/blogs-sitemap.xml', 'SitemapController@blogs', 'sitemap.blogs_alias_plural');
Route::get('/ar-page-sitemap.xml', 'SitemapController@arPages', 'sitemap.ar_pages');
Route::get('/ar-pages-sitemap.xml', 'SitemapController@arPages', 'sitemap.ar_pages_plural');
Route::get('/ar-post-sitemap.xml', 'SitemapController@arBlogs', 'sitemap.ar_posts');
Route::get('/ar-posts-sitemap.xml', 'SitemapController@arBlogs', 'sitemap.ar_posts_plural');
Route::get('/ar-blog-sitemap.xml', 'SitemapController@arBlogs', 'sitemap.ar_blogs_alias');
Route::get('/ar-blogs-sitemap.xml', 'SitemapController@arBlogs', 'sitemap.ar_blogs_alias_plural');
Route::get('/robots.txt', 'RobotsController@index', 'robots');
// Route::get('/branding-agency-in-dubai', 'FrontendController@brandAgencyDubai', 'brandagencydubai');
// Route::get('/branding-agency-in-dubai-2', 'FrontendController@brandAgencyDubai2', 'brandagencydubai2');
// Route::get('/website-design-company-in-dubai', 'FrontendController@websiteDesignDubai', 'websitedesigndubai');
// Route::get('/website-design-company-in-dubai-2', 'FrontendController@websiteDesignDubai2', 'websitedesigndubai2');
Route::get('/website-development-company-in-dubai', 'FrontendController@websiteDevelopmentDubai', 'websitedevelopmentdubai');
Route::get('/full-funnel-performance-marketing', 'FrontendController@fullFunnelPerformanceMarketing', 'fullFunnelPerformanceMarketing');
Route::get('/email-marketing-company-in-dubai', 'FrontendController@emailMarketingDubai', 'emailmarketingdubai');
// Route::get('/email-marketing-company-in-dubai-2', 'FrontendController@emailMarketingDubai2', 'emailmarketingdubai2');

Route::get('/pay-per-click-ppc-services-in-dubai', 'FrontendController@payPerClickServicesDubai', 'payperclickservicesdubai');
// Route::get('/pay-per-click-ppc-services-in-dubai-2', 'FrontendController@payPerClickServicesDubai2', 'payperclickservicesdubai2');
Route::get('/search-engine-marketing-agency-in-dubai', 'FrontendController@searchEngineMarketingAgencyDubai', 'searchenginemarketingagencydubai');
Route::get('/ecommerce-seo-services-in-dubai', 'FrontendController@ecommerceSeoServicesDubai', 'ecommerceseoservicesdubai');
// Route::get('/local-seo-services-in-dubai', 'FrontendController@localSeoServicesDubai', 'localseoservicesdubai');
Route::get('/video-marketing-agency-dubai', 'FrontendController@videoMarketingDubai', 'videomarketingdubai');
// Route::get('/video-marketing-agency-dubai-2', 'FrontendController@videoMarketingDubai2', 'videomarketingdubai2');
Route::get('/facebook-marketing-agency-in-dubai', 'FrontendController@facebookMarketingDubai', 'facebookmarketingdubai');
// Route::get('/facebook-marketing-agency-in-dubai-2', 'FrontendController@facebookMarketingDubai2', 'facebookmarketingdubai2');

Route::get('/instagram-advertising-agency-in-dubai', 'FrontendController@instagramMarketingDubai', 'instagrammarketingdubai');
// Route::get('/instagram-advertising-agency-in-dubai-2', 'FrontendController@instagramMarketingDubai2', 'instagrammarketingdubai2');
// Route::get('/twitter-advertising-dubai', 'FrontendController@twitterMarketingDubai', 'twittermarketingdubai');
Route::get('/twitter-advertising-dubai', 'FrontendController@twitterMarketingDubai2', 'twittermarketingdubai2');
// Route::get('/pinterest-advertising-services-in-dubai', 'FrontendController@pinterestMarketingDubai', 'pinterestmarketingdubai');
Route::get('/pinterest-advertising-services-in-dubai', 'FrontendController@pinterestMarketingDubai2', 'pinterestmarketingdubai2');
Route::get('/tiktok-marketing-agency-in-dubai', 'FrontendController@tiktokMarketingDubai', 'tiktokmarketingdubai');
// Route::get('/seo-audit-services-in-dubai', 'FrontendController@seoAuditServicesInDubai', 'seoauditservicesdubai');
Route::get('/online-reputation-management-services-in-dubai', 'FrontendController@onlineReputationManagementServicesInDubai', 'onlinereputationmanagementservicesindubai');
Route::get('/content-marketing-agency-dubai', 'FrontendController@contentMarketingAgencyDubai', 'contentmarketingagencydubai');
Route::get('/ui-ux-design-company-in-dubai', 'FrontendController@uiuxDesignCompanyInDubai', 'uiuxdesigncompanyindubai');
// Route::get('/ui-ux-design-company-in-dubai-2', 'FrontendController@uiuxDesignCompanyInDubai2', 'uiuxdesigncompanyindubai2');
Route::get('/logo-designing-dubai', 'FrontendController@logoDesigningDubai', 'logodesigningdubai');
// Route::get('/logo-designing-company-in-dubai-2', 'FrontendController@logoDesigningDubai2', 'logodesigningdubai2');
Route::get('/creative-advertising-agency-in-dubai', 'FrontendController@creativeAdvertisingAgencyDubai', 'creativeadvertisingagencydubai');
// Route::get('/creative-advertising-agency-in-dubai-2', 'FrontendController@creativeAdvertisingAgencyDubai2', 'creativeadvertisingagencydubai2');
Route::get('/wordpress-development-company-in-dubai', 'FrontendController@wordpressDevelopmentCompanyInDubai', 'wordpressdevelopmentcompanyindubai');
// Route::get('/wordpress-development-company-in-dubai-2', 'FrontendController@wordpressDevelopmentCompanyInDubai2', 'wordpressdevelopmentcompanyindubai2');
// Route::get('/laravel-development-company-in-dubai', 'FrontendController@laravelDevelopmentCompanyInDubai', 'laraveldevelopmentcompanyindubai');
Route::get('/laravel-development-company-in-dubai', 'FrontendController@laravelDevelopmentCompanyInDubai2', 'laraveldevelopmentcompanyindubai2');
Route::get('/angular-development-company-in-dubai', 'FrontendController@angularDevelopmentCompanyInDubai', 'angulardevelopmentcompanyindubai');
Route::get('/nextjs-development-company-in-dubai', 'FrontendController@nextjsDevelopmentCompanyInDubai', 'nextjsdevelopmentcompanyindubai');
Route::get('/shopify-development-company-in-dubai', 'FrontendController@shopifyDevelopmentCompanyInDubai', 'shopifydevelopmentcompanyindubai');
Route::get('/wix-development-company-in-dubai', 'FrontendController@wixDevelopmentCompanyInDubai', 'wixdevelopmentcompanyindubai');
Route::get('/webflow-development-company-in-dubai', 'FrontendController@webflowDevelopmentCompanyInDubai', 'webflowdevelopmentcompanyindubai');
Route::get('/magento-website-development-dubai', 'FrontendController@megentoWebsiteDevelopmentDubai', 'megentowebsitedevelopmentdubai');
// Route::get('/magento-website-development-dubai-2', 'FrontendController@megentoWebsiteDevelopmentDubai2', 'megentowebsitedevelopmentdubai2');
Route::get('/drupal-website-development-company-in-dubai', 'FrontendController@durpalWebsiteDevelopmentCompanyInDubai', 'durpalwebsitedevelopmentcompanyindubai');
// Route::get('/drupal-website-development-company-in-dubai-2', 'FrontendController@durpalWebsiteDevelopmentCompanyInDubai2', 'durpalwebsitedevelopmentcompanyindubai2');
Route::get('/ecommerce-development-company-dubai', 'FrontendController@ecommerceDevelopmentCompanyInDubai', 'ecommercedevelopmentcompanyindubai');
// Route::get('/ecommerce-development-company-dubai-2', 'FrontendController@ecommerceDevelopmentCompanyInDubai2', 'ecommercedevelopmentcompanyindubai2');
Route::get('/conversion-rate-optimization-agency-dubai', 'FrontendController@conversionRateOptimizationAgencyDubai', 'conversionrateoptimizationagencydubai');
Route::get('/clear-cache', 'FrontendController@clearCache', 'clear.cache');
Route::get('/seo-calculator', 'FrontendController@seoCalculator', 'seo.calculator');
Route::post('/seo-calculator/submit', 'FrontendController@submitSeoCalculator', 'seo.calculator.submit');
Route::get('/digital-cost-calculator', 'FrontendController@digitalCostCalculator', 'digital.cost.calculator');
Route::post('/digital-cost-calculator/submit', 'FrontendController@submitDigitalCostCalculator', 'digital.cost.calculator.submit');

// Route::get('/real-estate-marketing-services-2', 'FrontendController@realEstateMerketingServices2', 'realestatemerketingservices2_root');

// industries
Route::group(['prefix' => '/industries'], function () {
    Route::get('/', 'FrontendController@industries', 'industries');
    // Route::get('/real-estate-marketing-services', 'FrontendController@realEstateMerketingServices', 'realestatemerketingservices');
    // Route::get('/real-estate-marketing-services-2', 'FrontendController@realEstateMerketingServices2', 'realestatemerketingservices2');
    Route::get('/real-estate-ppc-agency-in-dubai-uae', 'FrontendController@realEstatePpcServices', 'realestateppcservices');
    // Route::get('/real-estate-seo-agency-in-dubai-uae', 'FrontendController@realEstateSeoServices', 'realestateseoservices');
    Route::get('/e-commerce-marketing-service', 'FrontendController@ecommerceMarketingServices', 'ecommercemarketingservices');
    Route::get('/healthcare-marketing-services', 'FrontendController@healthcareMarketingServices', 'healthcaremarketingservices');
    Route::get('/education-marketing-services', 'FrontendController@educationMarketingServices', 'educationmarketingservices');
    Route::get('/b2b-corporate-marketing-services', 'FrontendController@b2bCorporateMarketingServices', 'b2bcorporatemarketingservices');
    Route::get('/travel-agency-marketing-services', 'FrontendController@travelAgencyMarketingServices', 'travelagencymanagementservices');
    Route::get('/digital-marketing-for-dentists', 'FrontendController@digitalMarketingForDentists', 'digitalmarketingfordentists');
    Route::get('/digital-marketing-for-automotive', 'FrontendController@digitalMarketingForAutomotive', 'digitalmarketingforautomotive');
    Route::get('/digital-marketing-for-law-firms', 'FrontendController@digitalMarketingForLawFirms', 'digitalmarketingforlawfirms');
});

// case studies 
// Route::get('/case-study', 'FrontendController@casestudies', 'casestudies');
Route::group(['prefix' => '/case-study'], function () {
    Route::get('/', 'FrontendController@casestudies', 'casestudies');
    Route::get('/cover-b-wesite', 'FrontendController@coverbwesite', 'coverbwesite');
    Route::get('/e-commerce', 'FrontendController@ecommerce', 'ecommerce');
    Route::get('/education-institution', 'FrontendController@educationinstitution', 'educationinstitution');
    Route::get('/equence', 'FrontendController@equence', 'equence');
    Route::get('/hotel', 'FrontendController@hotel', 'hotel');
    Route::get('/square-one', 'FrontendController@squareone', 'squareone');
    Route::get('/take-leap', 'FrontendController@takeleap', 'takeleap');
    Route::get('/nanoprecise-sci-corp', 'FrontendController@nanoprecisescicorp', 'nanoprecisescicorp');

    Route::get('/travel-agency', 'FrontendController@travelagency', 'travelagency');
    Route::get('/wipro-infrastructure-engineering', 'FrontendController@wiproinfrastructureengineering', 'wiproinfrastructureengineering');
    Route::get('/real-estate-case-study-1', 'FrontendController@realEstateCaseStudy1', 'realestatecasestudy1');
    Route::get('/real-estate-case-study-2', 'FrontendController@realEstateCaseStudy2', 'realestatecasestudy2');
    Route::get('/real-estate-case-study-3', 'FrontendController@realEstateCaseStudy3', 'realestatecasestudy3');
    Route::get('/real-estate-case-study-4', 'FrontendController@realEstateCaseStudy4', 'realestatecasestudy4');
});




// others pages
Route::get('/b2b-company-in-dubai', 'FrontendController@b2bCompanyInDubai', 'b2bcompanyindubai');
Route::get('/content-writing-company-in-dubai', 'FrontendController@contentWritingCompanyInDubai', 'contentwritingcompanyindubai');
Route::get('/corporate-event-management-company-in-dubai', 'FrontendController@corporateEventManagementCompanyInDubai', 'corporateeventmanagementcompanyindubai');
Route::get('/corporate-event-planners-in-dubai', 'FrontendController@corporateEventPlannersInDubai', 'corporateeventplannersindubai');
Route::get('/corporate-photographers-in-al-ain', 'FrontendController@corporatePhotographersInAlAin', 'corporatephotographersinalain');
Route::get('/corporate-photographers-in-fujairah', 'FrontendController@corporatePhotographersInFujairah', 'corporatephotographersinfujairah');
Route::get('/corporate-photographers-in-ras-al-khaimah', 'FrontendController@corporatePhotographersInRasAlKhaimah', 'corporatephotographersinarasalkhaimah');
Route::get('/corporate-photographers-in-umm-al-quwain', 'FrontendController@corporatePhotographersInUmmAlQuwain', 'corporatephotographersinummalquwain');
Route::get('/corporate-photography-in-dubai', 'FrontendController@corporatePhotographyInDubai', 'corporatephotographyindubai');
Route::get('/corporate-photography-in-abu-dhabi', 'FrontendController@corporatePhotographyInAbuDhabi', 'corporatephotographyinabudhabi');
Route::get('/corporate-photography-in-saudi-arabia', 'FrontendController@corporatePhotographyInSaudiArabia', 'corporatephotographyinsaudiarabia');
Route::get('/corporate-photography-in-sharjah', 'FrontendController@corporatePhotographyInSharjah', 'corporatephotographyinsharjah');
Route::get('/corporate-video-production-agency-in-saudi-arabia', 'FrontendController@corporateVideoProductionAgencyInSaudiArabia', 'corporatevideoproductionagencyinsaudiarabia');
Route::get('/corporate-video-production-company-in-abu-dhabi', 'FrontendController@corporateVideoProductionCompanyInAbuDhabi', 'corporatevideoproductioncompanyinabudhabi');
Route::get('/corporate-video-production-company-in-al-ain', 'FrontendController@corporateVideoProductionCompanyInAlAin', 'corporatevideoproductioncompanyinalain');
Route::get('/corporate-video-production-company-in-fujairah', 'FrontendController@corporateVideoProductionCompanyInFujairah', 'corporatevideoproductioncompanyinfujairah');
Route::get('/corporate-video-production-company-in-sharjah', 'FrontendController@corporateVideoProductionCompanyInSharjah', 'corporatevideoproductioncompanyinsharjah');
Route::get('/corporate-video-production-company-in-umm-al-quwain', 'FrontendController@corporateVideoProductionCompanyInUmmAlQuwain', 'corporatevideoproductioncompanyinummalquwain');
Route::get('/corporate-video-production-in-ajman', 'FrontendController@corporateVideoProductionInAjman', 'corporatevideoproductioninajman');
Route::get('/corporate-video-production-in-ras-al-khaimah', 'FrontendController@corporateVideoProductionInRasAlKhaimah', 'corporatevideoproductioninarasalkhaimah');
Route::get('/corporate-video-production-services-in-dubai', 'FrontendController@corporateVideoProductionServicesInDubai', 'corporatevideoproductionservicesindubai');
Route::get('/creative-advertising-agency-in-abu-dhabi', 'FrontendController@creativeAdvertisingAgencyInAbuDhabi', 'creativeadvertisingagencyinabudhabi');
Route::get('/crypto/cryptocurrency-marketing-agency-dubai', 'FrontendController@cryptocurrencyMarketingAgencyDubai', 'cryptocurrencymarketingagencydubai');
Route::get('/digital-marketing-agency-in-abu-dhabi', 'FrontendController@digitalmarketingagencyinabudhabi', 'digitalmarketingagencyinabudhabi');
Route::get('/digital-marketing-agency-in-ajman', 'FrontendController@digitalmarketingagencyinajman', 'digitalmarketingagencyinajman');
Route::get('/digital-marketing-agency-in-al-ain', 'FrontendController@digitalmarketingagencyinalain', 'digitalmarketingagencyinalain');
// Route::get('/digital-marketing-agency-in-dubai', 'FrontendController@digitalmarketingagencyindubai', 'digitalmarketingagencyindubai');
// Route::get('/digital-marketing-agency-in-dubai-uae', 'FrontendController@digitalmarketingagencyindubaiuae', 'digitalmarketingagencyindubaiuae');
Route::get('/digital-marketing-agency-in-fujairah', 'FrontendController@digitalmarketingagencyinfujairah', 'digitalmarketingagencyinfujairah');
Route::get('/digital-marketing-agency-in-ras-al-khaimah', 'FrontendController@digitalmarketingagencyinarasalkhaimah', 'digitalmarketingagencyinarasalkhaimah');
Route::get('/digital-marketing-agency-in-sharjah', 'FrontendController@digitalmarketingagencyinsharjah', 'digitalmarketingagencyinsharjah');
Route::get('/digital-marketing-agency-in-umm-al-quwain', 'FrontendController@digitalmarketingagencyinummalquwain', 'digitalmarketingagencyinummalquwain');
Route::get('/ecommerce-web-development-services', 'FrontendController@ecommercwebdevelopmentservices', 'ecommercewebdevelopmentservices');
Route::get('/email-marketing-company-in-abu-dhabi', 'FrontendController@emailmarketingcompanyinabudhabi', 'emailmarketingcompanyinabudhabi');
Route::get('/email-marketing-company-in-ajman', 'FrontendController@emailmarketingcompanyinajman', 'emailmarketingcompanyinajman');
Route::get('/email-marketing-company-in-al-quwain', 'FrontendController@emailmarketingcompanyinalquwain', 'emailmarketingcompanyinalquwain');
Route::get('/email-marketing-company-in-fujairah', 'FrontendController@emailmarketingcompanyinfujairah', 'emailmarketingcompanyinfujairah');
Route::get('/email-marketing-company-in-ras-al-khaimah', 'FrontendController@emailmarketingcompanyinrasalkhaimah', 'emailmarketingcompanyinrasalkhaimah');
Route::get('/email-marketing-company-in-sharjah', 'FrontendController@emailmarketingcompanyinsharjah', 'emailmarketingcompanyinsharjah');
Route::get('/email-marketing-company-in-umm-al-quwain', 'FrontendController@emailmarketingcompanyinummalquwain', 'emailmarketingcompanyinummalquwain');
Route::get('/event-photography-in-dubai', 'FrontendController@eventphotographyindubai', 'eventphotographyindubai');
Route::get('/event-video-production-company-in-dubai', 'FrontendController@eventvideoproductioncompanyindubai', 'eventvideoproductioncompanyindubai');
Route::get('/google-penalty-recovery-services-in-dubai', 'FrontendController@googlepenaltyrecoveryservicesindubai', 'googlepenaltyrecoveryservicesindubai');
Route::get('/graphic-design-company-in-abu-dhabi', 'FrontendController@graphicdesigncompanyinabudhabi', 'graphicdesigncompanyinabudhabi');
// Route::get('/instagram-advertising-agency-in-dubai', 'FrontendController@instagramadvertisingagencyindubai', 'instagramadvertisingagencyindubai');
Route::get('/mobile-app-development-company-in-abu-dhabi', 'FrontendController@mobileappdevelopmentcompanyinabudhabi', 'mobileappdevelopmentcompanyinabudhabi');
Route::get('/mobile-app-development-in-dubai', 'FrontendController@mobileappdevelopmentindubai', 'mobileappdevelopmentindubai');
Route::get('/mobile-app-marketing-dubai', 'FrontendController@mobileappmarketingdubai', 'mobileappmarketingdubai');
// Route::get('/new-about-us', 'FrontendController@newaboutus', 'newaboutus');
Route::get('/performance-marketing-agency-in-dubai-uae', 'FrontendController@performancemarketing', 'performancemarketing');
// Route::get('/performance-marketing-2', 'FrontendController@performancemarketing', 'performancemarketing2');
Route::get('/ppc-company-in-abu-dhabi', 'FrontendController@ppccompanyinabudhabi', 'ppccompanyinabudhabi');
Route::get('/pr-agency-dubai', 'FrontendController@pragencydubai', 'pragencydubai');
Route::get('/pr-agency-in-abu-dhabi', 'FrontendController@pragencyinabudhabi', 'pragencyinabudhabi');
Route::get('/privacy-policy', 'FrontendController@privacypolicy', 'privacypolicy');
Route::get('/quora-marketing', 'FrontendController@quoramarketing', 'quoramarketing');
Route::get('/retail-marketing-agency-dubai', 'FrontendController@retailmarketingagencydubai', 'retailmarketingagencydubai');
Route::get('/seo-agencies-in-dubai', 'FrontendController@seoagenciesindubai', 'seoagenciesindubai');
Route::get('/seo-agency-aden-yemen', 'FrontendController@seoagencyadenyemen', 'seoagencyadenyemen');
Route::get('/seo-agency-al-khobar-saudi-arabia', 'FrontendController@seoagencyalkhobarsaudiarabia', 'seoagencyalkhobarsaudiarabia');
Route::get('/seo-agency-in-abu-dhabi', 'FrontendController@seoagencyinabudhabi', 'seoagencyinabudhabi');
Route::get('/seo-agency-in-ajman', 'FrontendController@seoagencyinajman', 'seoagencyinajman');
Route::get('/seo-agency-in-baghdad', 'FrontendController@seoagencyinbaghdad', 'seoagencyinbaghdad');
Route::get('/seo-agency-in-cairo', 'FrontendController@seoagencyincairo', 'seoagencyincairo');
Route::get('/seo-agency-in-fujairah', 'FrontendController@seoagencyinfujairah', 'seoagencyinfujairah');
Route::get('/seo-agency-in-ras-al-khaimah', 'FrontendController@seoagencyinaraskhaimah', 'seoagencyinaraskhaimah');
Route::get('/seo-agency-in-salalah', 'FrontendController@seoagencyinsalalah', 'seoagencyinsalalah');
Route::get('/seo-agency-in-sharjah', 'FrontendController@seoagencyinsharjah', 'seoagencyinsharjah');
Route::get('/seo-agency-in-umm-al-quwain', 'FrontendController@seoagencyinummalquwain', 'seoagencyinummalquwain');
Route::get('/seo-agency-kuwait-city', 'FrontendController@seoagencykuwaitcity', 'seoagencykuwaitcity');
Route::get('/seo-company-in-aden-yemen', 'FrontendController@seocompanyinadenyemen', 'seocompanyinadenyemen');
Route::get('/seo-company-in-aleppo-syria', 'FrontendController@seocompanyinalepposyria', 'seocompanyinalepposyria');
Route::get('/seo-company-in-dhahran-ksa', 'FrontendController@seocompanyindhahranksa', 'seocompanyindhahranksa');
Route::get('/seo-company-in-khor-fakken', 'FrontendController@seocompanyinkhorfakken', 'seocompanyinkhorfakken');
Route::get('/seo-company-jordan', 'FrontendController@seocompanyjordan', 'seocompanyjordan');
Route::get('/seo-in-abu-dhabi', 'FrontendController@seoinabudhabi', 'seoinabudhabi');
Route::get('/seo-in-al-khobar-saudi-arabia', 'FrontendController@seoinalkhobarsaudiarabia', 'seoinalkhobarsaudiarabia');
Route::get('/seo-in-bahrain', 'FrontendController@seoinbahrain', 'seoinbahrain');
Route::get('/seo-in-dammam', 'FrontendController@seoindammam', 'seoindammam');
Route::get('/seo-in-dhahran-ksa', 'FrontendController@seoindhahranksa', 'seoindhahranksa');
Route::get('/seo-in-hawally-kuwait', 'FrontendController@seoinhawallykuwait', 'seoinhawallykuwait');
Route::get('/seo-in-jeddah', 'FrontendController@seoinjeddah', 'seoinjeddah');
Route::get('/seo-in-jordan', 'FrontendController@seoinjordan', 'seoinjordan');
Route::get('/seo-in-kuwait', 'FrontendController@seoinkuwait', 'seoinkuwait');
Route::get('/seo-in-mecca-saudi-arabia', 'FrontendController@seoinmeccasaudiarabia', 'seoinmeccasaudiarabia');
Route::get('/seo-in-medina-saudi-arabia', 'FrontendController@seoinmedinasaudiarabia', 'seoinmedinasaudiarabia');
Route::get('/seo-in-muscat', 'FrontendController@seoinmuscat', 'seoinmuscat');
Route::get('/seo-in-qatar', 'FrontendController@seoinqatar', 'seoinqatar');
Route::get('/seo-in-riyadh', 'FrontendController@seoinriyadh', 'seoinriyadh');
Route::get('/seo-in-saudi-arabia', 'FrontendController@seoinsaudiarabia', 'seoinsaudiarabia');
Route::get('/seo-page-one', 'FrontendController@seopageone', 'seopageone');
Route::get('/seo-services-in-dhahran', 'FrontendController@seoservicesindhahran', 'seoservicesindhahran');
Route::get('/seo-services-in-mecca-saudi-arabia', 'FrontendController@seoservicesinmeccasaudiarabia', 'seoservicesinmeccasaudiarabia');
Route::get('/seo-services-manama', 'FrontendController@seoservicesmanama', 'seoservicesmanama');
Route::get('/seo-services-salalah', 'FrontendController@seoservicessalalah', 'seoservicessalalah');
Route::get('/sms-marketing-dubai', 'FrontendController@smsmarketingdubai', 'smsmarketingdubai');
Route::get('/social-media-marketing-company-in-abu-dhabi', 'FrontendController@socialmediamarketingcompanyinabudhabi', 'socialmediamarketingcompanyinabudhabi');
Route::get('/start-with-full-funnel-performance-marketing', 'FrontendController@startwithfullfunnelperformancemarketing', 'startwithfullfunnelperformancemarketing');
Route::get('/technology-content-writing-company-in-dubai', 'FrontendController@technologycontentwritingcompanyindubai', 'technologycontentwritingcompanyindubai');
Route::get('/terms-and-conditions', 'FrontendController@termsandconditions', 'termsandconditions');
Route::get('/ui-ux-design-company-in-abu-dhabi', 'FrontendController@uiuxdesigncompanyinabudhabi', 'uiuxdesigncompanyinabudhabi');
Route::get('/ui-ux-design-company-in-ajman', 'FrontendController@uiuxdesigncompanyinajman', 'uiuxdesigncompanyinajman');
Route::get('/ui-ux-design-company-in-al-ain', 'FrontendController@uiuxdesigncompanyinalain', 'uiuxdesigncompanyinalain');
Route::get('/ui-ux-design-company-in-fujairah', 'FrontendController@uiuxdesigncompanyinfujairah', 'uiuxdesigncompanyinfujairah');
Route::get('/ui-ux-design-company-in-ras-al-khaimah', 'FrontendController@uiuxdesigncompanyinrasalkhaimah', 'uiuxdesigncompanyinrasalkhaimah');
Route::get('/ui-ux-design-company-in-sharjah', 'FrontendController@uiuxdesigncompanyinsharjah', 'uiuxdesigncompanyinsharjah');
Route::get('/ui-ux-design-company-in-umm-al-quwain', 'FrontendController@uiuxdesigncompanyinummalquwain', 'uiuxdesigncompanyinummalquwain');
Route::get('/website-design-company-in-abu-dhabi', 'FrontendController@websitedesigncompanyinabudhabi', 'websitedesigncompanyinabudhabi');
Route::get('/website-development-company-in-abu-dhabi', 'FrontendController@websitedevelopmentcompanyinabudhabi', 'websitedevelopmentcompanyinabudhabi');
Route::get('/website-maintenance-company-in-abu-dhabi', 'FrontendController@websitemaintenancecompanyinabudhabi', 'websitemaintenancecompanyinabudhabi');
Route::get('/whatsapp-marketing-in-dubai', 'FrontendController@whatsappmarketingindubai', 'whatsappmarketingindubai');
Route::get('/search-engine-optimization', 'FrontendController@searchEngineOptimization', 'searchengineoptimization');
Route::get('/ecommerce-website-development-company-in-abu-dhabi', 'FrontendController@ecommercewebsitedevelopmentcompanyinabudhabi', 'ecommercewebsitedevelopmentcompanyinabudhabi');
Route::get('/logo-design-company-in-abu-dhabi', 'FrontendController@logodesigncompanyinabudhabi', 'logodesigncompanyinabudhabi');

//kuwait pages
Route::group(['prefix' => '/kuwait'], function () {
    Route::get('/b2b-marketing-services', 'FrontendController@b2bmarketingserviceskuwait', 'b2bmarketingagencyindubai');
    Route::get('/content-writing-services', 'FrontendController@contentwritingserviceskuwait', 'contentwritingservices');
    Route::get('/digital-marketing-services', 'FrontendController@digitalmarketingserviceskuwait', 'digitalmarketingservices');
    Route::get('/email-marketing-services', 'FrontendController@emailmarketingserviceskuwait', 'emailmarketingservices');
    Route::get('/ppc-services', 'FrontendController@ppcserviceskuwait', 'ppcservices');
    Route::get('/pr-services', 'FrontendController@prserviceskuwait', 'prservices');
    Route::get('/seo-services', 'FrontendController@seoserviceskuwait', 'seoservices');
    Route::get('/social-media-marketing-services', 'FrontendController@socialmediamarketingserviceskuwait', 'socialmediamarketingservices');
    Route::get('/ui-ux-design-services', 'FrontendController@uixuxdesignserviceskuwait', 'uixuxdesignservices');
    Route::get('/website-design-and-development-services', 'FrontendController@websitedesignanddevelopmentserviceskuwait', 'websitedesignanddevelopmentservices');
});

//development pages
Route::group(['prefix' => '/development'], function () {
    Route::get('/android-app-development-company-dubai', 'FrontendController@androidAppDevelopmentCompanyDubai', 'androidappdevelopmentcompanydubai');
    Route::get('/cross-platform-app-development-company-in-dubai', 'FrontendController@crossPlatformAppDevelopmentCompanyInDubai', 'crossplatformappdevelopmentcompanyindubai');
    Route::get('/flutter-app-development-company-in-dubai', 'FrontendController@flutterAppDevelopmentCompanyInDubai', 'flutterappdevelopmentcompanyindubai');
    Route::get('/hybrid-app-development-company-in-dubai', 'FrontendController@hybridAppDevelopmentCompanyInDubai', 'hybridappdevelopmentcompanyindubai');
    Route::get('/ios-app-development-company-in-dubai', 'FrontendController@iosAppDevelopmentCompanyInDubai', 'iosappdevelopmentcompanyindubai');
    Route::get('/react-native-app-development-company-in-dubai', 'FrontendController@reactNativeAppDevelopmentCompanyInDubai', 'reactnativeappdevelopmentcompanyindubai');
});

// bahrain pages
Route::group(['prefix' => '/bahrain'], function () {
    Route::get('/b2b-marketing-services', 'FrontendController@b2bMarketingServices', 'b2bmarketingagencyindubai');
    Route::get('/content-writing-services', 'FrontendController@contentWritingServices', 'contentwritingservices');
    Route::get('/digital-marketing-services', 'FrontendController@digitalMarketingServices', 'digitalmarketingservices');
    Route::get('/email-marketing-services', 'FrontendController@emailMarketingServices', 'emailmarketingservices');
    Route::get('/ppc-services', 'FrontendController@ppcServices', 'ppcservices');
    Route::get('/pr-services', 'FrontendController@prServices', 'prservices');
    Route::get('/seo-services', 'FrontendController@seoServices', 'seoservices');
    Route::get('/social-media-marketing-services', 'FrontendController@socialMediaMarketingServices', 'socialmedia  marketingagencyinbahrain');
    Route::get('/ui-ux-design-services', 'FrontendController@uiUxDesignServices', 'uiuxdesignservices');
    Route::get('/website-design-and-development-services', 'FrontendController@websiteDesignAndDevelopmentServices', 'websitedesignanddevelopmentservices');
});

Route::group(['prefix' => '/careers'], function () {
    Route::get('/', 'FrontendController@careers', 'careers');
    Route::get('/business-growth-manager', 'FrontendController@businessGrowthManager', 'businessgrowthmanager');
    Route::get('/corporate-headshot-photographer', 'FrontendController@corporateHeadshotPhotographer', 'corporateheadshotphotographer');
    Route::get('/copywriter', 'FrontendController@copywriter', 'copywriter');
    Route::get('/content-writer-intern', 'FrontendController@contentWriterIntern', 'contentwriterintern');
    Route::get('/creative-lead', 'FrontendController@creativeLead', 'creativelead');
    Route::get('/digital-marketer', 'FrontendController@digitalMarketer', 'digitalmarketer');
    Route::get('/digital-marketing-manager', 'FrontendController@digitalMarketingManager', 'digitalmarketingmanager');
    Route::get('/event-marketing-manager', 'FrontendController@eventMarketingManager', 'eventmarketingmanager');
    Route::get('/full-stack-developer', 'FrontendController@fullStackDeveloper', 'fullstackdeveloper');
    Route::get('/graphic-designer', 'FrontendController@graphicDesigner', 'graphicdesigner');
    Route::get('/group-account-manager', 'FrontendController@groupAccountManager', 'groupaccountmanager');
    Route::get('/lead-copywriter', 'FrontendController@leadCopywriter', 'leadcopywriter');
    Route::get('/photographers-and-editor', 'FrontendController@photographersAndEditor', 'photographersandeditor');
    Route::get('/php-developer', 'FrontendController@phpDeveloper', 'phpdeveloper');
    Route::get('/public-relation-executive', 'FrontendController@publicRelationExecutive', 'publicrelationexecutive');
    Route::get('/seo-executive', 'FrontendController@seoExecutive', 'seoexecutive');
    Route::get('/seo-manager', 'FrontendController@seoManager', 'seomanager');
    Route::get('/smm-process', 'FrontendController@smmProcess', 'smmprocess');
    Route::get('/ui-designer', 'FrontendController@uiDesigner', 'uidesigner');
    Route::get('/ux-designer', 'FrontendController@uxDesigner', 'uxdesigner');
    Route::get('/videographer-and-editor', 'FrontendController@videographerAndEditor', 'videographerandeditor');
    Route::post('/submit', 'FrontendController@sendCareerInformation', 'careers.submit');
});

Route::get('/aeo-agency-dubai', 'FrontendController@aeoAgencyDubai', 'aeoagencydubai');
Route::get('/geo-agency-dubai', 'FrontendController@geoAgencyDubai', 'geoagencydubai');
Route::get('/seo-link-building-agency-dubai', 'FrontendController@seoLinkBuildingAgencyDubai', 'seolinkbuildingagencydubai');
Route::get('/local-seo-agency-dubai', 'FrontendController@localSEOAgencyDubai', 'localseoadgencydubai');
Route::get('/testimonials', 'FrontendController@testimonials', 'testimonials');
Route::get('/search-everywhere-service', 'FrontendController@searchEverywhereService', 'searcheverywhereservice');


Route::get('/influencer-list', 'FrontendController@influencerlist', 'influencer-list');



Route::group(['prefix' => '/admin'], function () {
    Route::get('/', 'Admin\AdminController@index', 'admin.index');
    Route::get('/login', 'Admin\AdminController@login', 'admin.login');
    Route::post('/login', 'Admin\AdminController@processLogin', 'admin.processLogin');

    Route::middleware('AdminAuth', function () {
        Route::get('/dashboard', 'Admin\AdminController@dashboard', 'admin.dashboard');
        Route::get('/logout', 'Admin\AdminController@logout', 'admin.logout');
        Route::get('/profile', 'Admin\AdminController@profile', 'admin.profile');
        Route::post('/profile', 'Admin\AdminController@updateProfile', 'admin.updateProfile');
        // Blog Categories Management
        Route::get('/blog-categories', 'Admin\AdminBlogCategoryController@index', 'admin.blogCategories.index');
        Route::get('/blog-categories/create', 'Admin\AdminBlogCategoryController@create', 'admin.blogCategories.create');
        Route::post('/blog-categories', 'Admin\AdminBlogCategoryController@store', 'admin.blogCategories.store');
        Route::get('/blog-categories/{id}/edit', 'Admin\AdminBlogCategoryController@edit', 'admin.blogCategories.edit');
        Route::post('/blog-categories/{id}', 'Admin\AdminBlogCategoryController@update', 'admin.blogCategories.update');
        Route::post('/blog-categories/{id}/delete', 'Admin\AdminBlogCategoryController@destroy', 'admin.blogCategories.destroy');
        Route::post('/blog-categories/update-order', 'Admin\AdminBlogCategoryController@updateOrder', 'admin.blogCategories.updateOrder');
        Route::get('/blog-categories/get-subcategories/{id}', 'Admin\AdminBlogCategoryController@getSubcategories', 'admin.blogCategories.getSubcategories');

        // Blog Posts Management
        Route::get('/blogs', 'Admin\AdminBlogController@index', 'admin.blogs_admin.index');
        Route::get('/blogs/bulk-upload', 'Admin\AdminBlogController@bulkUpload', 'admin.blogs_admin.bulk_upload');
        Route::post('/blogs/bulk-upload', 'Admin\AdminBlogController@processBulkUpload', 'admin.blogs_admin.process_bulk_upload');
        Route::get('/blogs/demo/{type}', 'Admin\AdminBlogController@downloadDemo', 'admin.blogs_admin.demo');
        Route::post('/blogs/bulk-delete', 'Admin\AdminBlogController@bulkDestroy', 'admin.blogs_admin.bulk_destroy');
        Route::get('/blogs/create', 'Admin\AdminBlogController@create', 'admin.blogs_admin.create');
        Route::post('/blogs', 'Admin\AdminBlogController@store', 'admin.blogs_admin.store');
        Route::get('/blogs/{id}/edit', 'Admin\AdminBlogController@edit', 'admin.blogs_admin.edit');
        Route::post('/blogs/{id}', 'Admin\AdminBlogController@update', 'admin.blogs_admin.update');
        Route::post('/blogs/{id}/delete', 'Admin\AdminBlogController@destroy', 'admin.blogs_admin.destroy');

        // SEO Management
        Route::get('/seo', 'Admin\AdminSeoController@index', 'admin.seo.index');
        Route::get('/seo/create', 'Admin\AdminSeoController@create', 'admin.seo.create');
        Route::post('/seo', 'Admin\AdminSeoController@store', 'admin.seo.store');
        Route::get('/seo/{id}/edit', 'Admin\AdminSeoController@edit', 'admin.seo.edit');
        Route::post('/seo/{id}', 'Admin\AdminSeoController@update', 'admin.seo.update');
        Route::post('/seo/{id}/delete', 'Admin\AdminSeoController@destroy', 'admin.seo.destroy');

        // Backup
        Route::get('/backup/export', 'Admin\AdminController@exportBackup', 'admin.backup.export');
        Route::post('/backup/import', 'Admin\AdminController@importBackup', 'admin.backup.import');
        Route::get('/backup/progress', 'Admin\AdminController@backupProgress', 'admin.backup.progress');
        Route::post('/backup/cleanup', 'Admin\AdminController@cleanupProgress', 'admin.backup.cleanup');

        Route::get('/backups', 'Admin\AdminBackupController@index', 'admin.backups.index');
        Route::post('/backups/settings', 'Admin\AdminBackupController@storeSettings', 'admin.backups.settings');
        Route::get('/backups/run', 'Admin\AdminBackupController@runBackup', 'admin.backups.run');
        Route::post('/backups/delete-all', 'Admin\AdminBackupController@deleteAll', 'admin.backups.deleteAll');
        Route::post('/backups/bulk-delete', 'Admin\AdminBackupController@bulkDelete', 'admin.backups.bulkDelete');
        Route::post('/backups/clean-orphans', 'Admin\AdminBackupController@cleanOrphans', 'admin.backups.cleanOrphans');
        Route::get('/backups/{id}/download', 'Admin\AdminBackupController@download', 'admin.backups.download');
        Route::get('/backups/{id}/send', 'Admin\AdminBackupController@sendEmail', 'admin.backups.send');
        Route::post('/backups/{id}/delete', 'Admin\AdminBackupController@destroy', 'admin.backups.delete');

        // Sitemap Management
        Route::get('/sitemap', 'Admin\AdminSitemapController@index', 'admin.sitemap.index');
        Route::post('/sitemap', 'Admin\AdminSitemapController@update', 'admin.sitemap.update');
        Route::post('/sitemap/sync', 'Admin\AdminSitemapController@sync', 'admin.sitemap.sync');
        Route::post('/sitemap/sync-pages', 'Admin\AdminSitemapController@syncPages', 'admin.sitemap.sync_pages');
        Route::post('/sitemap/sync-blogs', 'Admin\AdminSitemapController@syncBlogs', 'admin.sitemap.sync_blogs');
        Route::post('/sitemap/sync-ar-pages', 'Admin\AdminSitemapController@syncArPages', 'admin.sitemap.sync_ar_pages');
        Route::post('/sitemap/sync-ar-blogs', 'Admin\AdminSitemapController@syncArBlogs', 'admin.sitemap.sync_ar_blogs');

        // Robots.txt Management
        Route::get('/robots', 'Admin\AdminRobotsController@index', 'admin.robots.index');
        Route::post('/robots', 'Admin\AdminRobotsController@update', 'admin.robots.update');

        // Footer Custom HTML/CSS Content
        Route::get('/footer-contents', 'Admin\AdminFooterContentController@index', 'admin.footer_contents.index');
        Route::get('/footer-contents/create', 'Admin\AdminFooterContentController@create', 'admin.footer_contents.create');
        Route::post('/footer-contents', 'Admin\AdminFooterContentController@store', 'admin.footer_contents.store');
        Route::get('/footer-contents/{id}/edit', 'Admin\AdminFooterContentController@edit', 'admin.footer_contents.edit');
        Route::post('/footer-contents/{id}', 'Admin\AdminFooterContentController@update', 'admin.footer_contents.update');
        Route::post('/footer-contents/{id}/delete', 'Admin\AdminFooterContentController@destroy', 'admin.footer_contents.destroy');

        // Explore Related Services Management
        Route::get('/related-services', 'Admin\AdminRelatedServiceController@index', 'admin.related_services.index');
        Route::get('/related-services/create', 'Admin\AdminRelatedServiceController@create', 'admin.related_services.create');
        Route::post('/related-services', 'Admin\AdminRelatedServiceController@store', 'admin.related_services.store');
        Route::get('/related-services/{id}/edit', 'Admin\AdminRelatedServiceController@edit', 'admin.related_services.edit');
        Route::post('/related-services/{id}', 'Admin\AdminRelatedServiceController@update', 'admin.related_services.update');
        Route::post('/related-services/{id}/delete', 'Admin\AdminRelatedServiceController@destroy', 'admin.related_services.destroy');

        // Manual Breadcrumbs Management
        Route::get('/breadcrumbs', 'Admin\AdminBreadcrumbController@index', 'admin.breadcrumbs.index');
        Route::get('/breadcrumbs/create', 'Admin\AdminBreadcrumbController@create', 'admin.breadcrumbs.create');
        Route::post('/breadcrumbs', 'Admin\AdminBreadcrumbController@store', 'admin.breadcrumbs.store');
        Route::get('/breadcrumbs/{id}/edit', 'Admin\AdminBreadcrumbController@edit', 'admin.breadcrumbs.edit');
        Route::post('/breadcrumbs/{id}', 'Admin\AdminBreadcrumbController@update', 'admin.breadcrumbs.update');
        Route::post('/breadcrumbs/{id}/delete', 'Admin\AdminBreadcrumbController@destroy', 'admin.breadcrumbs.destroy');

        // Enquiries Management
        Route::get('/enquiries', 'Admin\AdminEnquiryController@index', 'admin.enquiries.index');
        Route::get('/enquiries-export-csv', 'Admin\AdminEnquiryController@exportCsv', 'admin.enquiries.export_csv');
        Route::get('/enquiries/{id}', 'Admin\AdminEnquiryController@show', 'admin.enquiries.show');
        Route::post('/enquiries/{id}/delete', 'Admin\AdminEnquiryController@destroy', 'admin.enquiries.destroy');

        // Media Management
        Route::get('/media', 'Admin\AdminMediaController@index', 'admin.media.index');
        Route::get('/media/list', 'Admin\AdminMediaController@list', 'admin.media.list');
        Route::post('/media/upload', 'Admin\AdminMediaController@upload', 'admin.media.upload');
        Route::post('/media/delete', 'Admin\AdminMediaController@delete', 'admin.media.delete');
        Route::post('/media/create-folder', 'Admin\AdminMediaController@createFolder', 'admin.media.createFolder');

        // Pages Management
        Route::get('/pages', 'Admin\AdminPageController@index', 'admin.pages.index');
        Route::get('/pages/bulk-upload', 'Admin\AdminPageController@bulkUpload', 'admin.pages.bulk_upload');
        Route::get('/pages/bulk-upload/sample-arabic-zip', 'Admin\AdminPageController@downloadArabicSampleZip', 'admin.pages.sample_arabic_zip');
        Route::post('/pages/bulk-upload', 'Admin\AdminPageController@processBulkUpload', 'admin.pages.process_bulk_upload');
        Route::get('/pages/create', 'Admin\AdminPageController@create', 'admin.pages.create');
        Route::post('/pages', 'Admin\AdminPageController@store', 'admin.pages.store');
        Route::get('/pages/preview', 'Admin\AdminPageController@preview', 'admin.pages.preview');
        Route::post('/pages/preview', 'Admin\AdminPageController@preview', 'admin.pages.preview');
        Route::post('/pages/bulk-delete', 'Admin\AdminPageController@bulkDestroy', 'admin.pages.bulk_destroy');
        Route::post('/pages/bulk-export', 'Admin\AdminPageController@bulkExport', 'admin.pages.bulk_export');
        Route::post('/pages/delete-all', 'Admin\AdminPageController@deleteAll', 'admin.pages.delete_all');
        Route::get('/pages/{id}/edit', 'Admin\AdminPageController@edit', 'admin.pages.edit');
        Route::post('/pages/{id}', 'Admin\AdminPageController@update', 'admin.pages.update');
        Route::post('/pages/{id}/delete', 'Admin\AdminPageController@destroy', 'admin.pages.destroy');
        Route::get('/pages/get-template-content', 'Admin\AdminPageController@getTemplateContent', 'admin.pages.get_template_content');
    });
});

// tools
Route::group(['prefix' => '/tools'], function () {
    Route::get('/', 'FrontendController@tools', 'tools');
    Route::get('/serp-simulator', 'FrontendController@serp', 'serp-simulator');
    Route::get('/xml-sitemap-generator', 'FrontendController@xmlsitemapgenerator', 'xmlsitemapgenerator');
    Route::post('/xml-sitemap-generator/generate', 'FrontendController@generateSitemapAction', 'xmlsitemapgenerator.generate');
    Route::get('/xml-sitemap-generator/stream', 'FrontendController@streamSitemapAction', 'xmlsitemapgenerator.stream');
    Route::get('/robot-txt-generator', 'FrontendController@robot', 'robot');
    Route::get('/website-grader', 'FrontendController@websiteGrader', 'website-grader');
    Route::get('/website-grader-report', 'FrontendController@websiteGraderReport', 'website-grader-report');
    Route::get('/schema-markup-generator', 'FrontendController@schemaMarkupGenerator', 'schema-markup-generator');
    Route::get('/http-status-checker', 'FrontendController@httpStatusChecker', 'http-status-checker');
    Route::post('/http-status-checker/bulk', 'FrontendController@httpStatusCheckBulk', 'http-status-checker.bulk');
    Route::post('/http-status-checker/fetch-sitemap', 'FrontendController@fetchSitemapUrls', 'http-status-checker.fetch-sitemap');

    // Image Alt Text Finder
    Route::get('/image-alt-text-finder', 'FrontendController@imageAltTextFinder', 'image-alt-text-finder');
    Route::post('/image-alt-text-finder/fetch', 'FrontendController@imageAltTextFinderFetch', 'image-alt-text-finder.fetch');
});
// Arabic Routes (/ar and /ar/*)
Route::get('/ar', 'FrontendController@arabicRouter', 'ar.home');
Route::get('/ar/{slug*}', 'FrontendController@arabicRouter', 'ar.page');

// Dynamic Page Routing - Catch-all for slug at root (supports sub-paths with *)
Route::get('/{slug*}', 'FrontendController@dynamicPage', 'page.dynamic');
