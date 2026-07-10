<?php

use Livewire\Component;

new class extends Component {
    //
};
?>

<div class="modal modalCentered fade modal-size-guide" id="size-guide">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content widget-tabs style-2">
            <div class="header">
                <ul class="widget-menu-tab">
                    <li class="item-title active">
                        <span class="inner h3">Size </span>
                    </li>
                    <li class="item-title">
                        <span class="inner h3">Size Guide</span>
                    </li>
                </ul>
                <span class="icon-close icon-close-popup" data-bs-dismiss="modal"></span>
            </div>
            <div class="wrap">
                <div class="widget-content-tab">
                    <div class="widget-content-inner active">
                        <div class="tab-size">
                            <div>
                                <div class="widget-size mb-24">
                                    <div class="box-title-size">
                                        <div class="title-size h6 text-black">Height</div>
                                        <div class="number-size text-small">
                                            <span class="max-size">100</span>
                                            <span class="">Cm</span>
                                        </div>
                                    </div>
                                    <div class="range-input">
                                        <div class="tow-bar-block">
                                            <div class="progress-size" style="width: 50%;"></div>
                                        </div>
                                        <input type="range" min="0" max="200" value="100" class="range-max">
                                    </div>
                                </div>
                                <div class="widget-size">
                                    <div class="box-title-size">
                                        <div class="title-size h6 text-black">Weight</div>
                                        <div class="number-size text-small">
                                            <span class="max-size">50</span>
                                            <span class="">Kg</span>
                                        </div>
                                    </div>
                                    <div class="range-input">
                                        <div class="tow-bar-block">
                                            <div class="progress-size" style="width: 50%;"></div>
                                        </div>
                                        <input type="range" min="0" max="100" value="50" class="range-max">
                                    </div>
                                </div>
                            </div>
                            <div class="size-button-wrap choose-option-list">
                                <div class="size-button-item choose-option-item">
                                    <h6 class="text">Thin</h6>
                                </div>
                                <div class="size-button-item choose-option-item select-option">
                                    <h6 class="text">Normal</h6>
                                </div>
                                <div class="size-button-item choose-option-item">
                                    <h6 class="text">Plump</h6>
                                </div>
                            </div>
                            <div class="suggests">
                                <h4 class="">Suggests for you:</h4>
                                <div class="suggests-list">
                                    <a href="#" class="suggests-item link h6">L - shirt</a>
                                    <a href="#" class="suggests-item link h6">XL - Pant</a>
                                    <a href="#" class="suggests-item link h6">31 - Jeans</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="widget-content-inner overflow-auto text-nowrap">
                        <table class="tab-sizeguide-table">
                            <thead>
                                <tr>
                                    <th>Size</th>
                                    <th>US</th>
                                    <th>Bust</th>
                                    <th>Waist</th>
                                    <th>Low Hip</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>XS</td>
                                    <td>2</td>
                                    <td>32</td>
                                    <td>24 - 25</td>
                                    <td>33 - 34</td>
                                </tr>
                                <tr>
                                    <td>S</td>
                                    <td>4</td>
                                    <td>26 - 27</td>
                                    <td>34 - 35</td>
                                    <td>35 - 26</td>
                                </tr>
                                <tr>
                                    <td>M</td>
                                    <td>6</td>
                                    <td>28 - 29</td>
                                    <td>36 - 37</td>
                                    <td>38 - 40</td>
                                </tr>
                                <tr>
                                    <td>L</td>
                                    <td>8</td>
                                    <td>30 - 31</td>
                                    <td>38 - 29</td>
                                    <td>42 - 44</td>
                                </tr>
                                <tr>
                                    <td>XL</td>
                                    <td>10</td>
                                    <td>32 - 33</td>
                                    <td>40 - 41</td>
                                    <td>45 - 47</td>
                                </tr>
                                <tr>
                                    <td>XXL</td>
                                    <td>12</td>
                                    <td>34 - 35</td>
                                    <td>42 - 43</td>
                                    <td>48 - 50</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>


                </div>
            </div>
        </div>
    </div>
</div>