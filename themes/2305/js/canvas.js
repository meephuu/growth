const DESIGN_WIDTH = 2048;
const DESIGN_HEIGHT = 2048;
const DESIGN_RATIO = DESIGN_HEIGHT/DESIGN_WIDTH;

const SOURCE_TREE_WIDTH = 450;
const SOURCE_TREE_HEIGHT = 625;

const TREE_WIDTH = SOURCE_TREE_WIDTH*0.85;
const TREE_HEIGHT = SOURCE_TREE_HEIGHT*0.85;

const SOURCE_SEED_WIDTH = 256;
const SOURCE_SEED_HEIGHT = 256;

const SEED_WIDTH = 256*0.5;
const SEED_HEIGHT = 256*0.5;

const SEED_RADIUS = 0.4*SEED_WIDTH;

const NUM_TREE = 25;
const SEED_AREA = { x: 292, y: 96, w: 287, h: 216 }


const CONNER_PLATFORM_POSITIONS = [
	{ x: 1027, y: 850 },
	{ x: 1842, y: 1311 },
	{ x: 1027, y: 1785 },
	{ x: 193 , y: 1308 }
]

let scale;
const canvas = document.getElementById('canvas');

canvas.addEventListener('pointerdown', onPointerDown);
canvas.addEventListener('pointermove', onPointerMove);
canvas.addEventListener('pointerup', onPointerUp);
canvas.addEventListener('pointerleave', onPointerLeave);
canvas.addEventListener('pointercancel', onPointerLeave);

const context = canvas.getContext('2d');

ajaxGet(getTreeUrl, onRecieveTree)

// function reloadTree() {
// 	ajaxGet(getTreeUrl, onRecieveTree)
// }

let treeList, seedList;

let pickedSeed;

let assetsInfo = [
    { source: THEME_URL + 'images/sample.png', name: 'sampleImage' },
    { source: THEME_URL + 'images/sampletree.jpg', name: 'sampleTree' },
    { source: THEME_URL + 'images/platform.png', name: 'platform' },
    { source: THEME_URL + 'images/tree.png', name: 'tree' },
    { source: THEME_URL + 'images/seed.png', name: 'seed' }
];
let assets = loadAssets(assetsInfo, updateCanvas);

function resizeCanvas() {

	if (maxCanvasWidth == 0) {
		canvas.width = canvas.parentElement.clientWidth;
	}
	else {
		canvas.width = 570;
	}

    canvas.height = DESIGN_RATIO * canvas.width;

    scale = canvas.width / DESIGN_WIDTH;

    context.scale(scale, scale);

    updateCanvas();
}

function onRecieveTree(result) {
    console.log(result);
	
	treeList = result.tree_array;
	seedList = result.seed_array;
    updateCanvas()
}

function updateCanvas() {
	context.clearRect(0, 0, DESIGN_WIDTH, DESIGN_HEIGHT);
    // fillRect(context, 0, 0, DESIGN_WIDTH, DESIGN_HEIGHT, 'pink', 0.5);

    context.drawImage(assets['platform'], 0, 0, DESIGN_WIDTH, DESIGN_HEIGHT);
    if (treeList) {
        for (let tree of treeList) {
            // console.log(tree);
			context.drawImage(assets['tree'], (tree.TreeTypeID - 1)*SOURCE_TREE_WIDTH, 0, SOURCE_TREE_WIDTH, SOURCE_TREE_HEIGHT, tree.PositionX - (TREE_WIDTH/2), tree.PositionY - TREE_HEIGHT + (0.03 * TREE_HEIGHT), TREE_WIDTH, TREE_HEIGHT);
        }
    }
	if (seedList) {
        for (let seed of seedList) {
            // console.log(seed);
			if (seed != pickedSeed) {
				context.drawImage(assets['seed'],
					(Math.round(seed.TreeTypeID/3.57))*SOURCE_SEED_WIDTH, 0, SOURCE_SEED_WIDTH, SOURCE_SEED_HEIGHT, 
					seed.PositionX - (SEED_WIDTH/2), seed.PositionY - (SEED_HEIGHT/2), SEED_WIDTH, SEED_HEIGHT
				);
			}
        }
    }
	if (pickedSeed) {
		if (isInsidePolygon(pickedSeed, CONNER_PLATFORM_POSITIONS)) {
			context.save();
			context.globalAlpha = 0.5;
			context.drawImage(assets['tree']
				, (pickedSeed.TreeTypeID - 1)*SOURCE_TREE_WIDTH, 0, SOURCE_TREE_WIDTH, SOURCE_TREE_HEIGHT,
				pickedSeed.x - (TREE_WIDTH/2), pickedSeed.y - TREE_HEIGHT + (0.03 * TREE_HEIGHT), TREE_WIDTH, TREE_HEIGHT
			);
			context.restore();	
		}
		else {
			context.drawImage(assets['seed'],
				(Math.round(pickedSeed.TreeTypeID/3.57))*SOURCE_SEED_WIDTH, 0, SOURCE_SEED_WIDTH, SOURCE_SEED_HEIGHT, 
				pickedSeed.x - (SEED_WIDTH/2), pickedSeed.y - (SEED_HEIGHT/2), SEED_WIDTH, SEED_HEIGHT
			);
		}

	}

	// stroke(context, CONNER_PLATFORM_POSITIONS[0].x, CONNER_PLATFORM_POSITIONS[0].y, CONNER_PLATFORM_POSITIONS[1].x, CONNER_PLATFORM_POSITIONS[1].y, 'black', 10);
	// stroke(context, CONNER_PLATFORM_POSITIONS[1].x, CONNER_PLATFORM_POSITIONS[1].y, CONNER_PLATFORM_POSITIONS[2].x, CONNER_PLATFORM_POSITIONS[2].y, 'black', 10);
	// stroke(context, CONNER_PLATFORM_POSITIONS[2].x, CONNER_PLATFORM_POSITIONS[2].y, CONNER_PLATFORM_POSITIONS[3].x, CONNER_PLATFORM_POSITIONS[3].y, 'black', 10);
	// stroke(context, CONNER_PLATFORM_POSITIONS[3].x, CONNER_PLATFORM_POSITIONS[3].y, CONNER_PLATFORM_POSITIONS[0].x, CONNER_PLATFORM_POSITIONS[0].y, 'black', 10);
	// drawGrid(context, DESIGN_WIDTH, DESIGN_HEIGHT, 50, 'black', true)
}

function onPointerDown(event) {
    let p = convertPosition(event);
	for (let i = seedList.length - 1; i>=0; i--) {
		seed = seedList[i];
		// console.log(seed);
		let cx = seed.PositionX;
		let cy = seed.PositionY;
		let distance = Math.sqrt(Math.pow(p.x-cx, 2) + Math.pow(p.y-cy, 2));
		if (distance < SEED_RADIUS) {
			pickedSeed = seed;
			pickedSeed.x = seed.PositionX;
			pickedSeed.y = seed.PositionY;
			console.log(pickedSeed);
			break;
		
		}
	}    
	// if (isInsidePolygon(p, CONNER_PLATFORM_POSITIONS)) {
	// 	let r = random(NUM_TREE - 1);
	// 	context.drawImage(assets['tree'], r*SOURCE_TREE_WIDTH, 0, SOURCE_TREE_WIDTH, SOURCE_TREE_HEIGHT, p.x - (TREE_WIDTH/2), p.y - TREE_HEIGHT + (0.03 * TREE_HEIGHT), TREE_WIDTH, TREE_HEIGHT);
	// }
	// console.log(p.x, p.y);
}

function onPointerMove(event) {
    let p = convertPosition(event);
	if (pickedSeed) {
		pickedSeed.x = p.x;
		pickedSeed.y = p.y;
		updateCanvas();
		event.preventDefault();
	}
}

function onPointerUp(event) {
    let p = convertPosition(event);

	if (pickedSeed) {
		if (isInsidePolygon(pickedSeed, CONNER_PLATFORM_POSITIONS)) {
			location.href = plantTreeUrl + pickedSeed.TaskID + '/' + pickedSeed.x + '/' + pickedSeed.y;
		}
		else if (pickedSeed.x >= SEED_AREA.x && pickedSeed.x <= SEED_AREA.x + SEED_AREA.w && pickedSeed.y >= SEED_AREA.y && pickedSeed.y <= SEED_AREA.y + SEED_AREA.h) {
			location.href = placeSeedUrl + pickedSeed.TaskID + '/' + pickedSeed.x + '/' + pickedSeed.y;
		}
	}
	pickedSeed = null;
	updateCanvas();
}

function onPointerLeave(event) {
    let p = convertPosition(event);
	pickedSeed = null;
	updateCanvas();
}

function isInsidePolygon(p, positions) {
    // ray-casting algorithm based on
    // https://wrf.ecse.rpi.edu/Research/Short_Notes/pnpoly.html
    
    // let x = p.x, y = p,y;
    
    let isInside = false;

    for (let i = 0, j = positions.length - 1; i < positions.length; j = i++) {
        let xi = positions[i].x, yi = positions[i].y;
        let xj = positions[j].x, yj = positions[j].y;
        
        let isIntersect = ((yi > p.y) != (yj > p.y))
            && (p.x < (xj - xi) * (p.y - yi) / (yj - yi) + xi);
        if (isIntersect) {
            isInside = !isInside;
        }
    }
    
    return isInside;
};

function convertPosition(event) {
    return {
        x: event.offsetX / scale,
        y: event.offsetY / scale
    }
}

function fillRect(context, x, y, width, height, color, globalAlpha = 1) {
	context.save();
	context.fillStyle = color;
	context.globalAlpha = globalAlpha;
	context.fillRect(x, y, width, height);
	context.restore();
}

function fillText(context, text, x, y, font, color = 'black', textAlign = 'center', textBaseline = 'middle', globalAlpha = 1) {
	context.save();
	context.font = font;
	context.fillStyle = color;
	context.textAlign = textAlign;
	context.textBaseline = textBaseline;
	context.globalAlpha = globalAlpha;
	context.fillText(text, x, y);
	context.restore();
}

function strokeRect(context, x, y, width, height, color = 'black', lineWidth = 1, segments = [], globalAlpha = 1) {
	context.save();
	context.strokeStyle = color;
	context.lineWidth = lineWidth;
	context.setLineDash(segments);
	context.globalAlpha = globalAlpha;
	context.strokeRect(x, y, width, height);
	context.restore();
}

function stroke(context, x0, y0, x1, y1, color, lineWidth = 1, segments = [], lineCap = 'round', globalAlpha = 1) {
	context.save();

	context.strokeStyle = color;
	context.lineWidth = lineWidth;
	context.setLineDash(segments);
	context.lineCap = lineCap;
	context.globalAlpha = globalAlpha;

	context.beginPath();
	context.moveTo(x0, y0);
	context.lineTo(x1, y1);
	context.stroke();

	context.restore();
}

function drawGrid(context, mapWidth, mapHeight, span, color = 'black', showCoordinates = false, globalAlpha = 1) {
    context.save()
    let segment = span * 0.05;
    let column = Math.ceil(mapWidth / span);
    let row = Math.ceil(mapHeight / span);
    let fontSize = span * 0.25;
    let margin = span * 0.05;

    for (let c = 0; c < column; c++) {
        stroke(context, c * span, 0, c * span, mapHeight, color, 1, [segment, segment], 'butt', globalAlpha);
        if (showCoordinates == true) {
            fillText(context, c * span, c * span + margin, 0 + margin, fontSize + 'px Arial', color, 'left', 'top', globalAlpha);
        }
    }

    for (let r = 0; r < row; r++) {
        stroke(context, 0, r * span, mapWidth, r * span, color, 1, [segment, segment], 'butt', globalAlpha);
        if (showCoordinates == true) {
            fillText(context, r * span, 0 + margin, r * span + margin, fontSize + 'px Arial', color, 'left', 'top', globalAlpha);
        }
    }
    context.restore();
}

function fillCircle(context, cx, cy, radius, color, globalAlpha = 1) {
	context.save();
	context.fillStyle = color;
	context.globalAlpha = globalAlpha;
	context.beginPath();
	context.arc(cx, cy, radius, 0, 2 * Math.PI);
	context.fill();
	context.restore();
}

function strokeCircle(context, cx, cy, radius, color, lineWidth = 1, segments = [], globalAlpha = 1) {
	context.save();
	context.strokeStyle = color;
	context.lineWidth = lineWidth;
	context.setLineDash(segments);
	context.globalAlpha = globalAlpha;
	context.beginPath();
	context.arc(cx, cy, radius, 0, 2 * Math.PI);
	context.stroke();
	context.restore();
}

function loadAssets(assetsInfo, callback) {
	if (Array.isArray(assetsInfo) == false || assetsInfo.length == 0) {
		return false;
	}

	let assets = {};
	let countLoaded = 0;
	let totalAssets = 0;

	for (let assetInfo of assetsInfo) {
		if (!assetInfo.source || !assetInfo.name) {
			console.error('Asset source/name is not specified:', assetInfo);
			continue;
		}

		let fileName = assetInfo.source.split('/').pop();
		let fileExtension = fileName.split('.').pop().toLowerCase();

		switch (fileExtension) {
			case 'jpg':
			case 'jpeg':
			case 'png':
				totalAssets++;
				let image = new Image();
				image.src = assetInfo.source;
				image.addEventListener('load', onEachAssetLoad);
				assets[assetInfo.name] = image;
				break;
			case 'mp3':
			case 'wav':
				totalAssets++;
				let audio = new Audio(assetInfo.source);
				if (assetInfo.loop) {
					audio.loop = assetInfo.loop;
				}
				if (assetInfo.volume) {
					audio.volume = assetInfo.volume;
				}
				audio.addEventListener('canplay', onEachAssetLoad);
				audio.load();
				assets[assetInfo.name] = audio;
				break;
			case 'ttf':
			case 'otf':
			case 'woff':
				totalAssets++;
				let fontFace = new FontFace(assetInfo.name, `url(${assetInfo.source})`);
				document.fonts.add(fontFace);
				fontFace.load().then(onEachAssetLoad);
				break;
			case 'json':
				totalAssets++;
				fetch(assetInfo.source)
					.then((response) => response.json())
					.then((json) => {
						assets[assetInfo.name] = json;
						onEachAssetLoad();
					});
				break;
		}
	}

	function onEachAssetLoad(event) {
		// console.log(event);
		countLoaded++;
		callback(countLoaded, totalAssets);
	}

	return assets;
}

function random(max, min = 0) {
	return min + Math.floor(Math.random() * (max - min + 1));
}