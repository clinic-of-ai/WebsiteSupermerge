import React from 'react'
import './Navbar2.css'
import ImgAsset from '../public'
import undefined from "./undefined"
export default function Navbar2 () {
	return (
		<div className='Navbar2_Navbar2'>
			<div className='Container'>
				<div className='Column'>
					<div className='logo'>
						<img className='Vector' src = {ImgAsset.Navbar2_Vector} />
						<img className='Vector_1' src = {ImgAsset.Navbar2_Vector_1} />
						<img className='Vector_2' src = {ImgAsset.Navbar2_Vector_2} />
						<img className='Vector_3' src = {ImgAsset.Navbar2_Vector_3} />
					</div>
				</div>
				<div className='Column_1'>
					<span className='LinkOne'>Link One</span>
					<span className='LinkTwo'>Link Two</span>
					<span className='LinkThree'>Link Three</span>
					<div className='NavLinkDropdown'>
						<span className='LinkFour'>Link Four</span>
						<div className='ChevronDown'>
							<img className='Vector_4' src = {ImgAsset.Navbar2_Vector_4} />
						</div>
					</div>
				</div>
				<div className='Column_2'>
					<undefined className='Button'/>
				</div>
			</div>
		</div>
	)
}