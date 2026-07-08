import { Controller } from '@hotwired/stimulus';
import * as AsciinemaPlayer from 'asciinema-player';
import 'asciinema-player/dist/bundle/asciinema-player.css';

/* stimulusFetch: 'lazy' */
export default class extends Controller {
    static values = { url: String };
    static targets = ['player'];

    connect() {
        this.player = AsciinemaPlayer.create(this.urlValue, this.playerTarget, {
            controls: true,
            idleTimeLimit: 0.5,
            preload: true,
        });
    }

    disconnect() {
        this.player?.dispose();
    }
}
