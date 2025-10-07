import { Balloon } from './Balloon.js';
import { Game } from './Game.js';
import { Score } from './Score.js';
import { Sound } from './Sound.js';

const score = new Score();
const sound = new Sound();
const game = new Game();
const balloon = new Balloon(score, sound);

game.addEventHooks(score, balloon, sound);