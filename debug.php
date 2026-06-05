<?php                                                                                                                                                                                         
  error_reporting(E_ALL);                                                                                                                                                                       
  ini_set('display_errors', '1');                                                                                                                                                               
                                                                                                                                                                                                
  require_once __DIR__ . '/includes/config.php';                                                                                                                                                
  $page = 'home';                                                                                                                                                                               
  $pageTitle = 'WorldLink Travel & Recruitment - Your Gateway to the World';                                                                                                                    
  $pageDesc = 'Premium travel management';                                                                                                                                                      
  $settings = getSiteSettings();                                                                                                                                                                
  $packageObj = new Package();                                                                                                                                                                  
  $featuredPackages = $packageObj->getFeatured(4);                                                                                                                                              
  echo 'Packages: ' . count($featuredPackages) . '<br>';                                                                                                                                        
  $visaObj = new Visa();                                                                                                                                                                        
  $visaCountries = $visaObj->getCountries();                                                                                                                                                    
  echo 'Visa countries: ' . count($visaCountries) . '<br>';                                                                                                                                     
  $jobObj = new Job();                                                                                                                                                                          
  $featuredJobs = $jobObj->getFeatured(4);                                                                                                                                                      
  echo 'Jobs: ' . count($featuredJobs) . '<br>';                                                                                                                                                
  echo 'All data loaded OK';