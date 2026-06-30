    const fs = require('fs');
    const path = require('path');

    function getPngFiles(dir) {
        return fs.readdirSync(dir)
            .filter(file=>path.extname(file).toLowerCase() == '.png');
    }

    return getPngFiles('.');
    //console.log('Png files:', pngFiles);
