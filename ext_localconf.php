<?php

if (\TYPO3\CMS\Core\Utility\ExtensionManagementUtility::isLoaded('form')) {
    \TYPO3\CMS\Core\Utility\ExtensionManagementUtility::addTypoScriptSetup(trim('
        module.tx_form {
            settings {
                yamlConfigurations {
                    120 = EXT:user_homes/Configuration/Form/Setup.yaml
                }
            }
        }
        plugin.tx_form {
            settings {
                yamlConfigurations {
                    120 = EXT:user_homes/Configuration/Form/Setup.yaml
                }
            }
        }
    '));
}


$GLOBALS['TYPO3_CONF_VARS']['BE']['userHomePath'] = '1:user_homes/';