// JavaScript Configuration for Path Management
const APP_CONFIG = {
    basePath: '<?php echo BASE_PATH; ?>',
    
    url: function(path) {
        return this.basePath + (path.startsWith('/') ? '' : '/') + path;
    },
    
    asset: function(path) {
        return this.basePath + '/assets/' + path.replace(/^\//, '');
    }
};

// Helper function for easy access
function appUrl(path) {
    return APP_CONFIG.url(path);
}

function appAsset(path) {
    return APP_CONFIG.asset(path);
}
